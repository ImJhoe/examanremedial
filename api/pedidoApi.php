<?php
header('Content-Type: application/json');

require_once "../config/database.php";
require_once "../controller/PedidoController.php";
require '../vendor/autoload.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/JWT.php';
require_once __DIR__ . '/../vendor/firebase/php-jwt/src/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

define('JWT_SECRET', '12345');   // Cambia en producción
define('JWT_EXPIRATION', 3600);  // 1 hora

class PedidoAPI
{
    private $conn;
    private $input;
    private $pedidoController;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->input = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->pedidoController = new PedidoController($conn);
    }

    public function run()
    {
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
                case 'porCliente':
                    $this->porCliente();
                    break;
                case 'insertar':
                    $this->insertar();
                    break;
                case 'anular':
                    $this->anular();
                    break;
                case 'eliminarLogico':
                    $this->eliminarLogico();
                    break;
                case 'rangoFechas':
                    $this->rangoFechas();
                    break;
                case 'actualizar':
                    $this->actualizar();
                    break;
                default:
                    $this->respuesta(['error' => 'Acción no válida'], 400);
            }
        } catch (Exception $e) {
            $this->respuesta(['error' => $e->getMessage()], 500);
        }
    }

    private function respuesta($data, $code = 200)
    {
        http_response_code($code);
        echo json_encode($data);
        exit();
    }

    // ================== TOKEN ==================
    private function verificarToken()
    {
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
    private function listar()
    {
        $pedidos = $this->pedidoController->listarPedidos();
        $this->respuesta($pedidos);
    }

    private function obtener()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->respuesta(['error' => 'ID requerido'], 400);

        $pedido = $this->pedidoController->obtenerPedidoPorId($id);
        if (!$pedido) $this->respuesta(['error' => 'Pedido no encontrado'], 404);

        $productos = $this->pedidoController->obtenerProductosDePedido($id);
        $pedido['productos'] = $productos;

        $this->respuesta($pedido);
    }

    private function porCliente()
    {
        $cli_id = $_GET['cli_id'] ?? null;
        if (!$cli_id) $this->respuesta(['error' => 'Cliente requerido'], 400);

        // Obtener los pedidos crudos del cliente
        $pedidosCrudos = $this->pedidoController->obtenerPedidosPorClienteAPI($cli_id);

        $pedidos = [];
        $pedidoMap = [];

        foreach ($pedidosCrudos as $row) {
            $ped_id = $row['ped_id'];

            if (!isset($pedidoMap[$ped_id])) {
                // Solo una vez por pedido
                $pedidoMap[$ped_id] = [
                    'ped_id' => $ped_id,
                    'cli_id' => $row['cli_id'],
                    'fecha_pedido' => $row['fecha_pedido'],
                    'total' => $row['total'],
                    'cliente' => [
                        'nombre' => $row['cliente_nombre'] ?? 'Sin nombre',
                        'email' => $row['cliente_email'] ?? '',
                        'celular' => $row['cliente_celular'] ?? ''
                    ],
                    'productos' => []
                ];
            }

            // Agregar los productos
            $pedidoMap[$ped_id]['productos'][] = [
                'pro_id' => $row['pro_id'],
                'nombre' => $row['producto_nombre'] ?? 'Sin nombre',
                'cantidad' => $row['cantidad']
            ];
        }

        $pedidos = array_values($pedidoMap);
        $this->respuesta($pedidos);
    }


    private function insertar()
    {
        $cli_id = $this->input['cli_id'] ?? null;
        $productos = $this->input['productos'] ?? [];

        if (!$cli_id) $this->respuesta(['error' => 'Cliente requerido'], 400);

        $ped_id = $this->pedidoController->insertarPedido($cli_id, $productos);
        $this->respuesta(['mensaje' => 'Pedido insertado', 'ped_id' => $ped_id], 201);
    }

    private function anular()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->respuesta(['error' => 'ID requerido'], 400);

        $ok = $this->pedidoController->anularPedido($id);
        $this->respuesta(['mensaje' => $ok ? 'Pedido anulado' : 'No se pudo anular']);
    }

    private function eliminarLogico()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->respuesta(['error' => 'ID requerido'], 400);

        $ok = $this->pedidoController->eliminarLogicoPedidoPorEstado($id);
        $this->respuesta(['mensaje' => $ok ? 'Pedido eliminado lógicamente' : 'Ya estaba eliminado']);
    }

    private function rangoFechas()
    {
        $fechaInicio = $_GET['inicio'] ?? null;
        $fechaFin = $_GET['fin'] ?? null;

        if (!$fechaInicio || !$fechaFin) {
            $this->respuesta(['error' => 'Fechas requeridas'], 400);
        }

        $pedidos = $this->pedidoController->listarPedidosPorRangoFechas($fechaInicio, $fechaFin);
        $this->respuesta($pedidos);
    }

    private function actualizar()
    {
        $id = $this->input['ped_id'] ?? null;
        $cli_id = $this->input['cli_id'] ?? null;
        $productos = $this->input['productos'] ?? [];

        if (!$id || !$cli_id) {
            $this->respuesta(['error' => 'ID y cliente requeridos'], 400);
        }

        $ok = $this->pedidoController->actualizarPedido($id, $cli_id, $productos);
        $this->respuesta(['mensaje' => $ok ? 'Pedido actualizado' : 'No se pudo actualizar']);
    }
}

// Ejecutar API
$api = new PedidoAPI($conn);
$api->run();
