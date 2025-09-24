<?php
// controllers/ClienteController.php
require_once 'C:\wamp64\www\remedial4to\models\Cliente.php';

class ClienteController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function obtenerClientePorEmail($email) {
    $sql = "SELECT * FROM cliente WHERE email = ?";
    $stmt = $this->conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare: " . $this->conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_object();
    }
    return null;
}

    public function listarClientes() {
        $stmt = $this->conn->prepare("SELECT cli_id, nombre, email, celular, cedula, contrasena FROM Cliente ORDER BY cli_id DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        $clientes = [];
        while ($row = $result->fetch_assoc()) {
            $clientes[] = new Cliente(
                $row['cli_id'], $row['nombre'], $row['email'], $row['celular'], $row['cedula'], $row['contrasena']
            );
        }
        return $clientes;
    }

    public function obtenerClientePorId($id) {
        $stmt = $this->conn->prepare("SELECT cli_id, nombre, email, celular, cedula, contrasena FROM Cliente WHERE cli_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return new Cliente(
                $row['cli_id'], $row['nombre'], $row['email'], $row['celular'], $row['cedula'], $row['contrasena']
            );
        }
        return null;
    }

    public function insertarCliente($nombre, $email, $celular, $cedula, $contrasena) {
        // Hashear la contraseña antes de insertarla
        $hashedContrasena = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO Cliente (nombre, email, celular, cedula, contrasena) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $email, $celular, $cedula, $hashedContrasena);
        return $stmt->execute();
    }

    public function actualizarCliente($id, $nombre, $email, $celular, $cedula, $contrasena) {
        // Hashear la contraseña antes de actualizarla (solo si se proporciona una nueva)
        $hashedContrasena = !empty($contrasena) ? password_hash($contrasena, PASSWORD_DEFAULT) : $this->obtenerClientePorId($id)->getContrasena();
        $stmt = $this->conn->prepare("UPDATE Cliente SET nombre = ?, email = ?, celular = ?, cedula = ?, contrasena = ? WHERE cli_id = ?");
        $stmt->bind_param("sssssi", $nombre, $email, $celular, $cedula, $hashedContrasena, $id);
        return $stmt->execute();
    }

    public function eliminarCliente($id) {
        $stmt = $this->conn->prepare("DELETE FROM Cliente WHERE cli_id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}