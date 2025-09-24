<?php
// controllers/PedidoProductoController.php
require_once 'C:\wamp64\www\remedial4to\models\PedidoProducto.php';

class PedidoProductoController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function listarPorPedido($ped_id) {
        $stmt = $this->conn->prepare("SELECT * FROM PedidoProductos WHERE ped_id = ?");
        $stmt->bind_param("i", $ped_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $detalles = [];
        while ($row = $result->fetch_assoc()) {
            $detalles[] = new PedidoProducto(
                $row['pdd_id'], $row['ped_id'], $row['pro_id'], $row['cantidad'], $row['precio'], $row['valorTotal']
            );
        }
        return $detalles;
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM PedidoProductos WHERE pdd_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return new PedidoProducto(
                $row['pdd_id'], $row['ped_id'], $row['pro_id'], $row['cantidad'], $row['precio'], $row['valorTotal']
            );
        }
        return null;
    }

    public function insertarDetalle($ped_id, $pro_id, $cantidad) {
    // 1️⃣ Obtener el producto y su stock y precio
    $stmtProd = $this->conn->prepare("SELECT stock, precio FROM Productos WHERE pro_id = ?");
    $stmtProd->bind_param("i", $pro_id);
    $stmtProd->execute();
    $resultProd = $stmtProd->get_result();

    if ($resultProd->num_rows == 0) {
        throw new Exception("Producto no encontrado");
    }

    $producto = $resultProd->fetch_assoc();
    $stockActual = $producto['stock'];
    $precioUnitario = $producto['precio'];

    // 2️⃣ Validar si hay stock suficiente
    if ($cantidad > $stockActual) {
        throw new Exception("No hay stock suficiente. Stock disponible: $stockActual");
    }

    // 3️⃣ Calcular valor total
    $valorTotal = $cantidad * $precioUnitario;

    // 4️⃣ Insertar el detalle de pedido
    $stmt = $this->conn->prepare("INSERT INTO PedidoProductos (ped_id, pro_id, cantidad, precio, valorTotal) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiidd", $ped_id, $pro_id, $cantidad, $precioUnitario, $valorTotal);
    $ok = $stmt->execute();

    if (!$ok) {
        throw new Exception("Error al insertar el detalle de pedido");
    }

    // 5️⃣ Actualizar el stock del producto
    $nuevoStock = $stockActual - $cantidad;
    $stmtUpdate = $this->conn->prepare("UPDATE Productos SET stock = ? WHERE pro_id = ?");
    $stmtUpdate->bind_param("ii", $nuevoStock, $pro_id);
    $stmtUpdate->execute();

    return true;
}



    public function actualizarDetalle($id, $ped_id, $pro_id, $nuevaCantidad) {
    // 1️⃣ Obtener el detalle actual
    $detalleActual = $this->obtenerPorId($id);
    if (!$detalleActual) {
        throw new Exception("Detalle no encontrado");
    }

    $cantidadAnterior = $detalleActual->cantidad;

    // 2️⃣ Obtener stock y precio del producto
    $stmtProd = $this->conn->prepare("SELECT stock, precio FROM Productos WHERE pro_id = ?");
    $stmtProd->bind_param("i", $pro_id);
    $stmtProd->execute();
    $resultProd = $stmtProd->get_result();

    if ($resultProd->num_rows == 0) {
        throw new Exception("Producto no encontrado");
    }

    $producto = $resultProd->fetch_assoc();
    $stockActual = $producto['stock'];
    $precioUnitario = $producto['precio'];

    // 3️⃣ Calcular stock disponible considerando la cantidad anterior
    $stockDisponible = $stockActual + $cantidadAnterior;

    if ($nuevaCantidad > $stockDisponible) {
        throw new Exception("No hay stock suficiente. Stock disponible: $stockDisponible");
    }

    // 4️⃣ Calcular nuevo valor total
    $valorTotal = $nuevaCantidad * $precioUnitario;

    // 5️⃣ Actualizar el detalle
    $stmt = $this->conn->prepare("UPDATE PedidoProductos SET ped_id = ?, pro_id = ?, cantidad = ?, precio = ?, valorTotal = ? WHERE pdd_id = ?");
    $stmt->bind_param("iiiddi", $ped_id, $pro_id, $nuevaCantidad, $precioUnitario, $valorTotal, $id);
    $ok = $stmt->execute();

    if (!$ok) {
        throw new Exception("Error al actualizar el detalle de pedido");
    }

    // 6️⃣ Actualizar stock del producto
    $nuevoStock = $stockDisponible - $nuevaCantidad;
    $stmtUpdate = $this->conn->prepare("UPDATE Productos SET stock = ? WHERE pro_id = ?");
    $stmtUpdate->bind_param("ii", $nuevoStock, $pro_id);
    $stmtUpdate->execute();

    return true;
}

    public function eliminarDetalle($id) {
        $stmt = $this->conn->prepare("DELETE FROM PedidoProductos WHERE pdd_id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}