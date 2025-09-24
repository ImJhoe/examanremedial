<?php
// controllers/PedidoController.php
require_once 'C:\wamp64\www\remedial4to\models\Pedido.php';
require_once 'C:\wamp64\www\remedial4to\models\PedidoProducto.php';
require_once 'C:\wamp64\www\remedial4to\models\Producto.php';

class PedidoController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function obtenerProductosDePedido($ped_id) {
    $stmt = $this->conn->prepare(
        "SELECT pr.pro_id, pr.nombre, pp.cantidad, pp.precio, pp.valorTotal
         FROM PedidoProductos pp
         JOIN Productos pr ON pp.pro_id = pr.pro_id
         WHERE pp.ped_id = ?"
    );
    $stmt->bind_param("i", $ped_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}


    public function listarPedidos() {
    $sql = "SELECT p.*, c.nombre AS cliente_nombre 
            FROM Pedidos p
            JOIN Cliente c ON p.cli_id = c.cli_id
            WHERE p.estado = 'A'
            ORDER BY p.ped_id DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $pedidos = [];
    while ($row = $result->fetch_assoc()) {
        $pedidos[] = $row;
    }
    return $pedidos;
}


    public function obtenerPedidoPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM Pedidos WHERE ped_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
public function obtenerPedidosPorClienteAPI($cli_id) {
    $sql = "SELECT p.ped_id, p.cli_id, p.fecha_pedido, p.total, 
                   c.nombre AS cliente_nombre, c.email AS cliente_email, c.celular AS cliente_celular,
                   pr.pro_id, pr.nombre AS producto_nombre, pp.cantidad, pp.valorTotal
            FROM Pedidos p
            JOIN Cliente c ON p.cli_id = c.cli_id
            JOIN PedidoProductos pp ON p.ped_id = pp.ped_id
            JOIN Productos pr ON pp.pro_id = pr.pro_id
            WHERE p.cli_id = ? AND p.anulado = 0
            ORDER BY p.fecha_pedido DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $cli_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

    public function obtenerPedidosPorCliente($cli_id) {
        $sql = "SELECT p.ped_id, p.fecha_pedido, p.total, pr.pro_id, pr.nombre AS producto_nombre, pp.cantidad, pp.valorTotal
                FROM Pedidos p
                JOIN PedidoProductos pp ON p.ped_id = pp.ped_id
                JOIN Productos pr ON pp.pro_id = pr.pro_id
                WHERE p.cli_id = ? AND p.anulado = 0
                ORDER BY p.fecha_pedido DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $cli_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pedidos = [];
        while ($row = $result->fetch_assoc()) {
            $pedidos[] = $row;
        }
        return $pedidos;
    }

    public function insertarPedido($cli_id, $productos) {
    $this->conn->begin_transaction();
    try {
        // 1️⃣ Verificar que el cliente exista
        $stmtCliente = $this->conn->prepare("SELECT cli_id FROM Cliente WHERE cli_id = ?");
        $stmtCliente->bind_param("i", $cli_id);
        $stmtCliente->execute();
        $resultCliente = $stmtCliente->get_result();
        if ($resultCliente->num_rows === 0) {
            throw new Exception("Cliente no encontrado, no se puede crear el pedido.");
        }

        // 2️⃣ Validar productos
        if (empty($productos)) {
            throw new Exception("Debe seleccionar al menos un producto.");
        }

        foreach ($productos as $prod) {
            $stmt = $this->conn->prepare("SELECT stock, precio FROM Productos WHERE pro_id = ? FOR UPDATE");
            $stmt->bind_param("i", $prod['pro_id']);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            if (!$row) throw new Exception("Producto {$prod['pro_id']} no encontrado");
            if ($row['stock'] < $prod['cantidad']) throw new Exception("Stock insuficiente para {$prod['pro_id']}");
        }

        // 3️⃣ Insertar pedido
        $stmt = $this->conn->prepare("INSERT INTO Pedidos (cli_id, fecha_pedido, total, estado) VALUES (?, NOW(), 0, 'A')");
        $stmt->bind_param("i", $cli_id);
        $stmt->execute();
        $ped_id = $this->conn->insert_id;

        $total = 0;
        foreach ($productos as $prod) {
            $stmt = $this->conn->prepare("SELECT stock, precio FROM Productos WHERE pro_id = ? FOR UPDATE");
            $stmt->bind_param("i", $prod['pro_id']);
            $stmt->execute();
            $producto = $stmt->get_result()->fetch_assoc();

            $newStock = $producto['stock'] - $prod['cantidad'];
            $stmtUpdate = $this->conn->prepare("UPDATE Productos SET stock = ? WHERE pro_id = ?");
            $stmtUpdate->bind_param("ii", $newStock, $prod['pro_id']);
            $stmtUpdate->execute();

            $valorTotal = $prod['cantidad'] * $producto['precio'];
            $stmtInsert = $this->conn->prepare("INSERT INTO PedidoProductos (ped_id, pro_id, cantidad, precio, valorTotal) VALUES (?, ?, ?, ?, ?)");
            $stmtInsert->bind_param("iiidd", $ped_id, $prod['pro_id'], $prod['cantidad'], $producto['precio'], $valorTotal);
            $stmtInsert->execute();

            $total += $valorTotal;
        }

        // 4️⃣ Actualizar total del pedido
        $stmtTotal = $this->conn->prepare("UPDATE Pedidos SET total = ? WHERE ped_id = ?");
        $stmtTotal->bind_param("di", $total, $ped_id);
        $stmtTotal->execute();

        $this->conn->commit();
        return $ped_id;

    } catch (Exception $e) {
        $this->conn->rollback();
        throw $e;
    }
}

    public function anularPedido($ped_id) {
    $this->conn->begin_transaction();
    try {
        $stmt = $this->conn->prepare("SELECT pro_id, cantidad FROM PedidoProductos WHERE ped_id = ?");
        $stmt->bind_param("i", $ped_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $stmtUpdate = $this->conn->prepare("UPDATE Productos SET stock = stock + ? WHERE pro_id = ?");
            $stmtUpdate->bind_param("ii", $row['cantidad'], $row['pro_id']);
            $stmtUpdate->execute();
        }

        $stmt = $this->conn->prepare("UPDATE Pedidos SET anulado = 1 WHERE ped_id = ?");
        $stmt->bind_param("i", $ped_id);
        $stmt->execute();

        $this->conn->commit();
        return true;
    } catch (Exception $e) {
        $this->conn->rollback();
        throw $e;
    }
}

public function eliminarLogicoPedidoPorEstado($ped_id) {
    $this->conn->begin_transaction();
    try {
        // Verificar el estado y si está anulado
        $stmtCheck = $this->conn->prepare("SELECT estado, anulado FROM Pedidos WHERE ped_id = ?");
        $stmtCheck->bind_param("i", $ped_id);
        $stmtCheck->execute();
        $pedido = $stmtCheck->get_result()->fetch_assoc();

        if (!$pedido) throw new Exception("Pedido no encontrado.");

        // Si ya está eliminado lógicamente, no hacemos nada
        if ($pedido['estado'] === 'F') {
            $this->conn->commit();
            return false;
        }

        // Solo repone stock si NO está anulado
        if ($pedido['anulado'] != 1) {
            $stmt = $this->conn->prepare("SELECT pro_id, cantidad FROM PedidoProductos WHERE ped_id = ?");
            $stmt->bind_param("i", $ped_id);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $stmtUpdate = $this->conn->prepare("UPDATE Productos SET stock = stock + ? WHERE pro_id = ?");
                $stmtUpdate->bind_param("ii", $row['cantidad'], $row['pro_id']);
                $stmtUpdate->execute();
            }
        }

        // Cambiar estado a 'F' (eliminación lógica)
        $stmt = $this->conn->prepare("UPDATE Pedidos SET estado = 'F' WHERE ped_id = ?");
        $stmt->bind_param("i", $ped_id);
        $stmt->execute();

        $this->conn->commit();
        return true;

    } catch (Exception $e) {
        $this->conn->rollback();
        throw $e;
    }
}

    public function listarPedidosPorRangoFechas($fechaInicio, $fechaFin) {
    $sql = "SELECT p.*, c.nombre AS cliente_nombre 
            FROM Pedidos p 
            JOIN Cliente c ON p.cli_id = c.cli_id
            WHERE DATE(p.fecha_pedido) BETWEEN ? AND ? 
              AND p.estado = 'A'
            ORDER BY p.fecha_pedido DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $fechaInicio, $fechaFin);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}


    public function actualizarPedido($ped_id, $cli_id, $productos) {
    $this->conn->begin_transaction();
    try {
        // Obtener detalles actuales
        $stmt = $this->conn->prepare("SELECT pro_id, cantidad FROM PedidoProductos WHERE ped_id = ?");
        $stmt->bind_param("i", $ped_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $detallesActuales = [];
        while ($row = $result->fetch_assoc()) {
            $detallesActuales[$row['pro_id']] = $row['cantidad'];
        }

        $total = 0;

        foreach ($productos as $prod) {
            $pro_id = $prod['pro_id'];
            $cantidad = $prod['cantidad'];

            $stmt = $this->conn->prepare("SELECT stock, precio FROM Productos WHERE pro_id = ? FOR UPDATE");
            $stmt->bind_param("i", $pro_id);
            $stmt->execute();
            $producto = $stmt->get_result()->fetch_assoc();
            if (!$producto) throw new Exception("Producto $pro_id no encontrado");

            $diferencia = $cantidad - ($detallesActuales[$pro_id] ?? 0);
            if ($producto['stock'] < $diferencia) throw new Exception("Stock insuficiente para $pro_id");

            $stmtUpdate = $this->conn->prepare("UPDATE Productos SET stock = stock - ? WHERE pro_id = ?");
            $stmtUpdate->bind_param("ii", $diferencia, $pro_id);
            $stmtUpdate->execute();

            $valorTotal = $cantidad * $producto['precio'];
            $stmtInsert = $this->conn->prepare(
                "INSERT INTO PedidoProductos (ped_id, pro_id, cantidad, precio, valorTotal) 
                 VALUES (?, ?, ?, ?, ?) 
                 ON DUPLICATE KEY UPDATE cantidad = ?, precio = ?, valorTotal = ?"
            );
            $stmtInsert->bind_param("iiiddidd", $ped_id, $pro_id, $cantidad, $producto['precio'], $valorTotal, $cantidad, $producto['precio'], $valorTotal);
            $stmtInsert->execute();

            $total += $valorTotal;
            unset($detallesActuales[$pro_id]);
        }

        // Reponer stock y eliminar productos eliminados
        foreach ($detallesActuales as $pro_id => $cantidad) {
            $stmtUpdate = $this->conn->prepare("UPDATE Productos SET stock = stock + ? WHERE pro_id = ?");
            $stmtUpdate->bind_param("ii", $cantidad, $pro_id);
            $stmtUpdate->execute();

            $stmtDelete = $this->conn->prepare("DELETE FROM PedidoProductos WHERE ped_id = ? AND pro_id = ?");
            $stmtDelete->bind_param("ii", $ped_id, $pro_id);
            $stmtDelete->execute();
        }

        // Actualizar pedido
        $stmtUpdatePedido = $this->conn->prepare("UPDATE Pedidos SET cli_id = ?, total = ? WHERE ped_id = ?");
        $stmtUpdatePedido->bind_param("idi", $cli_id, $total, $ped_id);
        $stmtUpdatePedido->execute();

        $this->conn->commit();
        return true;
    } catch (Exception $e) {
        $this->conn->rollback();
        throw $e;
    }
}

}