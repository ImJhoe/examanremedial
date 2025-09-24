<?php
header('Content-Type: application/json');

require_once "../config/database.php";
require_once "../controller/PedidoProductoController.php";
require '../vendor/autoload.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/JWT.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// ================= CONFIGURACIÓN JWT =================
define('JWT_SECRET', '12345');   
define('JWT_EXPIRATION', 3600);  

class PedidoProductoAPI {
    private $conn;
    private $input;
    private $controller;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->input = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->controller = new PedidoProductoController($conn);
    }

    public function run() {
        $action = $_GET['action'] ?? '';
        $this->verificarToken(); // 🔒 Todas las acciones requieren token

        try {
            switch ($action) {
                case 'listar':
                    $this->listar();
                    break;
                case 'obtener':
                    $this->obtener();
                    break;
                case 'insertar':
                    $this->insertar();
                    break;
                case 'actualizar':
                    $this->actualizar();
                    break;
                case 'eliminar':
                    $this->eliminar();
                    break;
                default:
                    $this->respuesta(['error' => 'Acción no válida'], 400);
            }
        } catch (Exception $e) {
            $this->respuesta(['error' => $e->getMessage()], 500);
        }
    }

    private function respuesta($data, $code = 200) {
        http_response_code($code);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit();
    }

    // ================== TOKEN ==================
    private function verificarToken() {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';
        if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $this->respuesta(['error' => 'Token no proporcionado'], 401);
        }

        $token = $matches[1];
        try {
            $decoded = JWT::decode($token, new Key(JWT_SECRET, 'HS256'));
            return $decoded->data;
        } catch (Exception $e) {
            $this->respuesta(['error' => 'Token inválido: ' . $e->getMessage()], 401);
        }
    }

    // ================== MÉTODOS ==================

    private function listar() {
        $ped_id = $_GET['ped_id'] ?? null;
        if (!$ped_id) $this->respuesta(['error' => 'ped_id requerido'], 400);

        $detalles = $this->controller->listarPorPedido($ped_id);
        $this->respuesta($detalles);
    }

    private function obtener() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->respuesta(['error' => 'id requerido'], 400);

        $detalle = $this->controller->obtenerPorId($id);
        if (!$detalle) $this->respuesta(['error' => 'Detalle no encontrado'], 404);

        $this->respuesta($detalle);
    }

    private function insertar() {
    $ped_id = $this->input['ped_id'] ?? null;
    $pro_id = $this->input['pro_id'] ?? null;
    $cantidad = $this->input['cantidad'] ?? null;

    if (!$ped_id || !$pro_id || !$cantidad) {
        $this->respuesta(['error' => 'Todos los campos son obligatorios'], 400);
    }

    try {
        // Llamar al método que valida stock y calcula valorTotal automáticamente
        $ok = $this->controller->insertarDetalle($ped_id, $pro_id, $cantidad);

        $this->respuesta($ok ? ['mensaje' => 'Detalle agregado'] : ['error' => 'No se pudo agregar detalle']);
    } catch (Exception $e) {
        // Capturar errores como stock insuficiente o producto no encontrado
        $this->respuesta(['error' => $e->getMessage()], 400);
    }
}


    private function actualizar() {
    $id = $this->input['id'] ?? null;
    $ped_id = $this->input['ped_id'] ?? null;
    $pro_id = $this->input['pro_id'] ?? null;
    $cantidad = $this->input['cantidad'] ?? null;

    if (!$id || !$ped_id || !$pro_id || !$cantidad) {
        $this->respuesta(['error' => 'Todos los campos son obligatorios'], 400);
    }

    try {
        $ok = $this->controller->actualizarDetalle($id, $ped_id, $pro_id, $cantidad);
        $this->respuesta(['mensaje' => 'Detalle actualizado']);
    } catch (Exception $e) {
        $this->respuesta(['error' => $e->getMessage()], 400);
    }
}

    private function eliminar() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->respuesta(['error' => 'id requerido'], 400);

        $ok = $this->controller->eliminarDetalle($id);
        $this->respuesta($ok ? ['mensaje' => 'Detalle eliminado'] : ['error' => 'No se pudo eliminar detalle']);
    }
}

// ================== EJECUTAR API ==================
$api = new PedidoProductoAPI($conn);
$api->run();
