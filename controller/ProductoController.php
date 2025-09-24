<?php
// controllers/ProductoController.php
require_once 'C:\wamp64\www\remedial4to\models\Producto.php';

class ProductoController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function listarProductos() {
        $stmt = $this->conn->prepare("SELECT * FROM Productos ORDER BY pro_id DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        $productos = [];
        while ($row = $result->fetch_assoc()) {
            $productos[] = new Producto(
                $row['pro_id'], $row['nombre'], $row['precio'], $row['stock']
            );
        }
        return $productos;
    }

    public function obtenerProductoPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM Productos WHERE pro_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return new Producto(
                $row['pro_id'], $row['nombre'], $row['precio'], $row['stock']
            );
        }
        return null;
    }

    public function insertarProducto($nombre, $precio, $stock) {
        $stmt = $this->conn->prepare("INSERT INTO Productos (nombre, precio, stock) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nombre, $precio, $stock);
        return $stmt->execute();
    }

    public function actualizarProducto($id, $nombre, $precio, $stock) {
        $stmt = $this->conn->prepare("UPDATE Productos SET nombre = ?, precio = ?, stock = ? WHERE pro_id = ?");
        $stmt->bind_param("sdii", $nombre, $precio, $stock, $id);
        return $stmt->execute();
    }

    public function eliminarProducto($id) {
        $stmt = $this->conn->prepare("DELETE FROM Productos WHERE pro_id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}