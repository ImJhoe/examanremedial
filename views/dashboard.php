<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Dashboard - Sistema de Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        .card-custom {
            transition: transform 0.2s;
        }
        .card-custom:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h1><i class="bi bi-speedometer2"></i> Dashboard - Sistema de Pedidos</h1>
    <p class="lead">Bienvenido al panel de control. Aquí puedes gestionar clientes, pedidos y productos.</p>

    <!-- Resumen de Estadísticas -->
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
        <div class="col">
            <div class="card card-custom text-bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Clientes</h5>
                    <p class="card-text display-4"><?php echo isset($clientes) ? count($clientes) : 0; ?></p>
                    <a href="index.php?action=listarClientes" class="btn btn-light">Ver Clientes</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom text-bg-success">
                <div class="card-body">
                    <h5 class="card-title">Pedidos</h5>
                    <p class="card-text display-4"><?php echo isset($pedidos) ? count($pedidos) : 0; ?></p>
                    <a href="index.php?action=listarPedidos" class="btn btn-light">Ver Pedidos</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom text-bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Productos</h5>
                    <p class="card-text display-4"><?php echo isset($productos) ? count($productos) : 0; ?></p>
                    <a href="index.php?action=listarProductos" class="btn btn-light">Ver Productos</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
    <!-- Card existente: Gestionar Clientes -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-person-plus"></i> Gestionar Clientes</h5>
                <p class="card-text">Añade, edita o elimina clientes.</p>
                <a href="index.php?action=nuevoCliente" class="btn btn-primary">Nuevo Cliente</a>
            </div>
        </div>
    </div>

    <!-- Card existente: Gestionar Pedidos -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-cart-plus"></i> Gestionar Pedidos</h5>
                <p class="card-text">Crea o revisa pedidos.</p>
                <a href="index.php?action=nuevoPedido" class="btn btn-primary">Nuevo Pedido</a>
            </div>
        </div>
    </div>

    <!-- Nueva Card: Productos por Pedido -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-search"></i> Productos por Pedido</h5>
                <p class="card-text">Busca productos según el número de pedido.</p>
                <a href="index.php?action=buscarProductosPorPedido" class="btn btn-primary">Buscar</a>
            </div>
        </div>
    </div>

    
</div>

</div>
<script src="https://cdn.jsdelivr