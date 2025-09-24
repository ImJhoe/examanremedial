<?php
header('Content-Type: application/json');

require_once "../config/database.php";
require_once "../controller/ProductoController.php";
require '../vendor/autoload.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/JWT.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// ================= CONFIGURACIÓN JWT =================
define('JWT_SECRET', '12345');   // ⚠️ Cambiar en producción
define('JWT_EXPIRATION', 3600);  // 1 hora

class ProductoAPI {
    private $conn;
    private $input;
    private $productoController;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->input = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->productoController = new ProductoController($conn);
    }

    public function run() {
        $action = $_GET['action'] ?? '';
        try {
            switch ($action) {
                case 'listar':
                    $this->verificarToken();
                    $this->listarProductos();
                    break;
                case 'obtener':
                    $this->verificarToken();
                    $this->obtenerProducto();
                    break;
                case 'insertar':
                    $this->verificarToken();
                    $this->insertarProducto();
                    break;
                case 'actualizar':
                    $this->verificarToken();
                    $this->actualizarProducto();
                    break;
                case 'eliminar':
                    $this->verificarToken();
                    $this->eliminarProducto();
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

    // =================== VERIFICAR TOKEN ===================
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

    // =================== LISTAR PRODUCTOS ===================
    private function listarProductos() {
        $productos = $this->productoController->listarProductos();
        $resultado = [];
        foreach ($productos as $p) {
            $resultado[] = [
                'id' => $p->pro_id,
                'nombre' => $p->nombre,
                'precio' => $p->precio,
                'stock' => $p->stock
            ];
        }
        $this->respuesta($resultado);
    }

    // =================== OBTENER PRODUCTO ===================
    private function obtenerProducto() {
        $id = $_GET['id'] ?? null;
        if (!$id || !is_numeric($id)) {
            $this->respuesta(['error' => 'ID inválido'], 400);
        }

        $producto = $this->productoController->obtenerProductoPorId($id);
        if (!$producto) {
            $this->respuesta(['error' => 'Producto no encontrado'], 404);
        }

        $this->respuesta([
            'id' => $producto->pro_id,
            'nombre' => $producto->nombre,
            'precio' => $producto->precio,
            'stock' => $producto->stock
        ]);
    }

    // =================== INSERTAR PRODUCTO ===================
    private function insertarProducto() {
        $nombre = $this->input['nombre'] ?? '';
        $precio = $this->input['precio'] ?? null;
        $stock = $this->input['stock'] ?? null;

        if (!$nombre || $precio === null || $stock === null) {
            $this->respuesta(['error' => 'Todos los campos son obligatorios'], 400);
        }

        $ok = $this->productoController->insertarProducto($nombre, $precio, $stock);
        $this->respuesta(['mensaje' => $ok ? 'Producto insertado' : 'Error al insertar producto']);
    }

    // =================== ACTUALIZAR PRODUCTO ===================
    private function actualizarProducto() {
        $id = $this->input['id'] ?? null;
        $nombre = $this->input['nombre'] ?? '';
        $precio = $this->input['precio'] ?? null;
        $stock = $this->input['stock'] ?? null;

        if (!$id || !$nombre || $precio === null || $stock === null) {
            $this->respuesta(['error' => 'ID y todos los campos son obligatorios'], 400);
        }

        $ok = $this->productoController->actualizarProducto($id, $nombre, $precio, $stock);
        $this->respuesta(['mensaje' => $ok ? 'Producto actualizado' : 'Error al actualizar producto']);
    }

    // =================== ELIMINAR PRODUCTO ===================
    private function eliminarProducto() {
        $id = $_GET['id'] ?? null;
        if (!$id || !is_numeric($id)) {
            $this->respuesta(['error' => 'ID inválido'], 400);
        }

        $ok = $this->productoController->eliminarProducto($id);
        $this->respuesta(['mensaje' => $ok ? 'Producto eliminado' : 'Error al eliminar producto']);
    }
}

// ================== EJECUTAR API ==================
$productoAPI = new ProductoAPI($conn);
$productoAPI->run();
