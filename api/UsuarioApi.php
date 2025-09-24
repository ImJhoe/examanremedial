<?php
header('Content-Type: application/json');

require_once "../config/database.php";
require_once "../controller/ClienteController.php";
require '../vendor/autoload.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/JWT.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// ================= CONFIGURACIÓN JWT =================
define('JWT_SECRET', '12345');   // ⚠️ Cambiar en producción por una clave muy segura
define('JWT_EXPIRATION', 120);  // Token válido por 1 hora

class ClienteAPI {
    private $conn;
    private $input;
    private $clienteController;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->input = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->clienteController = new ClienteController($conn);
    }

    public function run() {
        $action = $_GET['action'] ?? '';
        try {
            switch ($action) {
                case 'login':
                    $this->login();
                    break;
                case 'getCliente':
                    $this->verificarToken();
                    $this->getCliente();
                    break;
                case 'listar':
                    $this->verificarToken();
                    $this->listarClientes();
                    break;
                case 'insertar':
                    $this->verificarToken();
                    $this->insertarCliente();
                    break;
                case 'actualizar':
                    $this->verificarToken();
                    $this->actualizarCliente();
                    break;
                case 'eliminar':
                    $this->verificarToken();
                    $this->eliminarCliente();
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

    // ======================= LOGIN =======================
    private function login() {
        $email = $this->input['email'] ?? '';
        $contrasena = $this->input['contrasena'] ?? '';

        if (empty($email) || empty($contrasena)) {
            $this->respuesta(['error' => 'Correo y contraseña son obligatorios'], 400);
        }

        $cliente = $this->clienteController->obtenerClientePorEmail($email);

        if (!$cliente) {
            $this->respuesta(['error' => 'Cliente no encontrado'], 404);
        }

        if (!password_verify($contrasena, $cliente->contrasena)) {
            $this->respuesta(['error' => 'Contraseña incorrecta'], 401);
        }

        $payload = [
            'iss' => 'tu-dominio.com',
            'aud' => 'tu-dominio.com',
            'iat' => time(),
            'exp' => time() + JWT_EXPIRATION,
            'data' => [
                'id' => $cliente->cli_id,
                'nombre' => $cliente->nombre,
                'email' => $cliente->email
            ]
        ];

        $jwt = JWT::encode($payload, JWT_SECRET, 'HS256');

        $this->respuesta([
            'mensaje' => 'Login exitoso',
            'cliente' => [
                'id' => $cliente->cli_id,
                'nombre' => $cliente->nombre,
                'email' => $cliente->email
            ],
            'token' => $jwt
        ]);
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

    // =================== OBTENER CLIENTE ===================
    private function getCliente() {
        $id = $_GET['id'] ?? null;
        if (!$id || !is_numeric($id)) {
            $this->respuesta(['error' => 'ID inválido'], 400);
        }

        $cliente = $this->clienteController->obtenerClientePorId($id);
        if (!$cliente) {
            $this->respuesta(['error' => 'Cliente no encontrado'], 404);
        }

        $this->respuesta([
            'id' => $cliente->cli_id,
            'nombre' => $cliente->nombre,
            'email' => $cliente->email,
            'celular' => $cliente->celular,
            'cedula' => $cliente->cedula
        ]);
    }

    // =================== LISTAR CLIENTES ===================
    private function listarClientes() {
        $clientes = $this->clienteController->listarClientes();
        $resultado = [];
        foreach ($clientes as $c) {
            $resultado[] = [
                'id' => $c->cli_id,
                'nombre' => $c->nombre,
                'email' => $c->email,
                'celular' => $c->celular,
                'cedula' => $c->cedula
            ];
        }
        $this->respuesta($resultado);
    }

    // =================== INSERTAR CLIENTE ===================
    private function insertarCliente() {
        $nombre = $this->input['nombre'] ?? '';
        $email = $this->input['email'] ?? '';
        $celular = $this->input['celular'] ?? '';
        $cedula = $this->input['cedula'] ?? '';
        $contrasena = $this->input['contrasena'] ?? '';

        if (!$nombre || !$email || !$celular || !$cedula || !$contrasena) {
            $this->respuesta(['error' => 'Todos los campos son obligatorios'], 400);
        }

        $ok = $this->clienteController->insertarCliente($nombre, $email, $celular, $cedula, $contrasena);
        $this->respuesta(['mensaje' => $ok ? 'Cliente insertado' : 'Error al insertar cliente']);
    }

    // =================== ACTUALIZAR CLIENTE ===================
    private function actualizarCliente() {
        $id = $this->input['id'] ?? null;
        $nombre = $this->input['nombre'] ?? '';
        $email = $this->input['email'] ?? '';
        $celular = $this->input['celular'] ?? '';
        $cedula = $this->input['cedula'] ?? '';
        $contrasena = $this->input['contrasena'] ?? '';

        if (!$id || !$nombre || !$email || !$celular || !$cedula) {
            $this->respuesta(['error' => 'ID y todos los campos son obligatorios'], 400);
        }

        $ok = $this->clienteController->actualizarCliente($id, $nombre, $email, $celular, $cedula, $contrasena);
        $this->respuesta(['mensaje' => $ok ? 'Cliente actualizado' : 'Error al actualizar cliente']);
    }

    // =================== ELIMINAR CLIENTE ===================
    private function eliminarCliente() {
        $id = $_GET['id'] ?? null;
        if (!$id || !is_numeric($id)) {
            $this->respuesta(['error' => 'ID inválido'], 400);
        }

        $ok = $this->clienteController->eliminarCliente($id);
        $this->respuesta(['mensaje' => $ok ? 'Cliente eliminado' : 'Error al eliminar cliente']);
    }
}

// ================== EJECUTAR API ==================
$clienteAPI = new ClienteAPI($conn);
$clienteAPI->run();
