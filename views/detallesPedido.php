<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalles del Pedido #<?= isset($ped_id) ? $ped_id : '' ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.table thead { background-color: #343a40; color: #fff; }
.table-striped > tbody > tr:nth-of-type(odd) { background-color: #e9ecef; }
h1 { font-size: 1.8rem; margin-bottom: 20px; }
.card { box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<div class="container mt-4">
    <div class="card p-4">
        <h1><i class="bi bi-card-list"></i> Detalles del Pedido #<?= isset($ped_id) ? $ped_id : '' ?></h1>
        
        <?php if (isset($detalles) && !empty($detalles)) { ?>
            <div class="table-responsive">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Valor Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalles as $det) { 
                        $producto = $productoController->obtenerProductoPorId($det->getPro_id());
                    ?>
                        <tr>
                            <td><?= $det->getPdd_id() ?></td>
                            <td><?= htmlspecialchars($producto->getNombre()) ?></td>
                            <td><?= $det->getCantidad() ?></td>
                            <td>$<?= number_format($det->getPrecio(), 2) ?></td>
                            <td>$<?= number_format($det->getValorTotal(), 2) ?></td>
                        </tr>
                    <?php } ?>
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">TOTAL PEDIDO:</td>
                        <td>$<?= number_format(array_sum(array_map(fn($d) => $d->getValorTotal(), $detalles)), 2) ?></td>
                    </tr>
                </tbody>
            </table>
            </div>
        <?php } else { ?>
            <div class="alert alert-info text-center">No hay detalles registrados para este pedido.</div>
        <?php } ?>

        <a href="index.php?action=listarPedidos" class="btn btn-primary mt-3"><i class="bi bi-arrow-left"></i> Volver a Pedidos</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
