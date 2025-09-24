<?php
// index.php
require_once 'config/database.php';

require_once 'controller/ClienteController.php';
require_once 'controller/PedidoController.php';
require_once 'controller/ProductoController.php';
require_once 'controller/PedidoProductoController.php';

$clienteController = new ClienteController($conn);
$pedidoController = new PedidoController($conn);
$productoController = new ProductoController($conn);
$pedidoProductoController = new PedidoProductoController($conn);

$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';
$cliente = null;
$pedido = null;
$producto = null;
$detalle = null;

switch ($action) {
    case 'dashboard':
        $clientes = $clienteController->listarClientes();
        $pedidos = $pedidoController->listarPedidos();
        $productos = $productoController->listarProductos();
        include 'views/dashboard.php';
        break;

    // --- CLIENTES ---
    case 'listarClientes':
        $clientes = $clienteController->listarClientes();
        include 'views/listarClientes.php';
        break;

    case 'nuevoCliente':
        $clientes = $clienteController->listarClientes();
        include 'views/listarClientes.php';
        break;

    case 'editarCliente':
        if (isset($_GET['id'])) {
            $cliente = $clienteController->obtenerClientePorId($_GET['id']);
        }
        $clientes = $clienteController->listarClientes();
        include 'views/listarClientes.php';
        break;

    case 'guardarCliente':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $celular = $_POST['celular'] ?? '';
            $cedula = $_POST['cedula'];
            $contrasena = $_POST['contrasena'];
            if ($clienteController->insertarCliente($nombre, $email, $celular, $cedula, $contrasena)) {
                header('Location: index.php?action=listarClientes');
            } else {
                echo "Error al guardar el cliente.";
            }
        }
        break;

    case 'actualizarCliente':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['cli_id'];
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $celular = $_POST['celular'] ?? '';
            $cedula = $_POST['cedula'];
            $contrasena = $_POST['contrasena'] ?? '';
            if ($clienteController->actualizarCliente($id, $nombre, $email, $celular, $cedula, $contrasena)) {
                header('Location: index.php?action=listarClientes');
            } else {
                echo "Error al actualizar el cliente.";
            }
        }
        break;

    case 'eliminarCliente':
        if (isset($_GET['id'])) {
            $clienteController->eliminarCliente($_GET['id']);
            header('Location: index.php?action=listarClientes');
        }
        break;

    // --- LISTAR PEDIDOS ---
    case 'listarPedidos':
        $pedidos = $pedidoController->listarPedidos();
        $clientes = $clienteController->listarClientes();
        $productos = $productoController->listarProductos();
        include 'views/listarPedidos.php';
        break;
        
    // --- LISTAR PEDIDOS ---
    case 'buscarProductosPorPedido':
        $pedidos = $pedidoController->listarPedidos();
        $clientes = $clienteController->listarClientes();
        $productos = $productoController->listarProductos();
        include 'views/buscarPedido.php';
        break;
        
        // --- NUEVO PEDIDO ---
    case 'nuevoPedido':
     $pedidos = $pedidoController->listarPedidos();
        $productos = $productoController->listarProductos();
        $clientes = $clienteController->listarClientes();
        include 'views/listarPedidos.php';
        break;

    // --- EDITAR PEDIDO ---
    case 'editarPedido':
        if (isset($_GET['id'])) {
            $pedido = $pedidoController->obtenerPedidoPorId($_GET['id']);
            $productosPedido = $pedidoController->obtenerProductosDePedido($_GET['id']);
        }
        $productos = $productoController->listarProductos();
        $clientes = $clienteController->listarClientes();
        include 'views/formPedido.php';
        break;

    // --- GUARDAR NUEVO PEDIDO ---
    case 'guardarPedido':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cli_id = $_POST['cli_id'];
            $productos = $_POST['productos'] ?? [];
            $productos = array_filter($productos, fn($p) => isset($p['pro_id'], $p['cantidad']) && $p['pro_id'] && $p['cantidad']);
            try {
                $pedidoController->insertarPedido($cli_id, $productos);
                header('Location: index.php?action=listarPedidos');
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
                $productos = $productoController->listarProductos();
                $clientes = $clienteController->listarClientes();
                include 'views/formPedido.php';
            }
        }
        break;

    // --- ACTUALIZAR PEDIDO ---
    case 'actualizarPedido':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ped_id = $_POST['ped_id'];
            $cli_id = $_POST['cli_id'];
            $productos = $_POST['productos'] ?? [];
            $productos = array_filter($productos, fn($p) => isset($p['pro_id'], $p['cantidad']) && $p['pro_id'] && $p['cantidad']);
            try {
                $pedidoController->actualizarPedido($ped_id, $cli_id, $productos);
                header('Location: index.php?action=listarPedidos');
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
                $pedido = $pedidoController->obtenerPedidoPorId($ped_id);
                $productosPedido = $pedidoController->obtenerProductosDePedido($ped_id);
                $productos = $productoController->listarProductos();
                $clientes = $clienteController->listarClientes();
                include 'views/formPedido.php';
            }
        }
        break;

    // --- ANULAR PEDIDO ---
    case 'anularPedido':
        if (isset($_GET['id'])) {
            try {
                $pedidoController->anularPedido($_GET['id']);
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
            header('Location: index.php?action=listarPedidos');
            exit;
        }
        break;
    // --- borrado PEDIDO ---
    case 'eliminarPedido':
        if (isset($_GET['id'])) {
            try {
                $pedidoController->eliminarLogicoPedidoPorEstado($_GET['id']);
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
            header('Location: index.php?action=listarPedidos');
            exit;
        }
        break;

    // --- PRODUCTOS ---
    case 'listarProductos':
        $productos = $productoController->listarProductos();
        include 'views/listarProductos.php';
        break;

    case 'nuevoProducto':
        $productos = $productoController->listarProductos();
        include 'views/listarProductos.php';
        break;

    case 'editarProducto':
        if (isset($_GET['id'])) {
            $producto = $productoController->obtenerProductoPorId($_GET['id']);
        }
        $productos = $productoController->listarProductos();
        include 'views/listarProductos.php';
        break;

    case 'guardarProducto':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'];
            $precio = $_POST['precio'];
            $stock = $_POST['stock'];
            if ($productoController->insertarProducto($nombre, $precio, $stock)) {
                header('Location: index.php?action=listarProductos');
            } else {
                echo "Error al guardar el producto.";
            }
        }
        break;

    case 'actualizarProducto':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['pro_id'];
            $nombre = $_POST['nombre'];
            $precio = $_POST['precio'];
            $stock = $_POST['stock'];
            if ($productoController->actualizarProducto($id, $nombre, $precio, $stock)) {
                header('Location: index.php?action=listarProductos');
            } else {
                echo "Error al actualizar el producto.";
            }
        }
        break;

    case 'eliminarProducto':
        if (isset($_GET['id'])) {
            $productoController->eliminarProducto($_GET['id']);
            header('Location: index.php?action=listarProductos');
        }
        break;

    // --- DETALLES PEDIDO ---
    case 'listarDetallesPedido':
        if (isset($_GET['id'])) {
            $detalles = $pedidoProductoController->listarPorPedido($_GET['id']);
            $productos = $productoController->listarProductos();
            $ped_id = $_GET['id'];
        }
        include 'views/detallesPedido.php';
        break;

    case 'nuevoDetallePedido':
        if (isset($_GET['ped_id'])) {
            $detalles = $pedidoProductoController->listarPorPedido($_GET['ped_id']);
            $productos = $productoController->listarProductos();
            $ped_id = $_GET['ped_id'];
        }
        include 'views/detallesPedido.php';
        break;

    case 'guardarDetallePedido':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ped_id = $_POST['ped_id'];
            $pro_id = $_POST['pro_id'];
            $cantidad = $_POST['cantidad'];
            $precio = $_POST['precio'];
            $valorTotal = $cantidad * $precio;
            if ($pedidoProductoController->insertarDetalle($ped_id, $pro_id, $cantidad, $precio, $valorTotal)) {
                header('Location: index.php?action=listarDetallesPedido&id=' . $ped_id);
            } else {
                echo "Error al guardar el detalle.";
            }
        }
        break;

    default:
        include 'views/dashboard.php';
        break;
}