<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Buscar Productos por Pedido</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body { background-color: #f5f6fa; }
    .card { border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    table { background-color: #fff; border-radius: 0.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    h2, h4 { margin-bottom: 20px; }
</style>
</head>
<body>
<div class="container py-4">

    <!-- Buscador interno de tabla dinámico -->
    <div class="card p-4 mb-4">
        <h4><i class="bi bi-filter"></i> Filtrar Pedidos</h4>
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="buscar_id" class="form-label">Número de Pedido</label>
                <input type="number" id="buscar_id" class="form-control" placeholder="Ej: 101">
            </div>
            <div class="col-md-3">
                <label for="buscar_fecha_inicio" class="form-label">Fecha Inicio</label>
                <input type="date" id="buscar_fecha_inicio" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="buscar_fecha_fin" class="form-label">Fecha Fin</label>
                <input type="date" id="buscar_fecha_fin" class="form-control">
            </div>
        </div>
    </div>

    <script>
    // Filtrado instantáneo de la tabla
    function filtrarTabla() {
        const idFilter = document.getElementById('buscar_id').value.trim();
        const fechaInicio = document.getElementById('buscar_fecha_inicio').value;
        const fechaFin = document.getElementById('buscar_fecha_fin').value;

        const tabla = document.querySelector('table.table-pedidos tbody');
        const filas = tabla.querySelectorAll('tr');

        filas.forEach(fila => {
            if(fila.querySelector('td') === null) return;

            const id = fila.cells[0].textContent.trim();
            const fecha = fila.cells[2].textContent.trim();

            let mostrar = true;

            if(idFilter && id !== idFilter) mostrar = false;
            if(fechaInicio && fecha < fechaInicio) mostrar = false;
            if(fechaFin && fecha > fechaFin) mostrar = false;

            fila.style.display = mostrar ? '' : 'none';
        });
    }

    document.getElementById('buscar_id').addEventListener('input', filtrarTabla);
    document.getElementById('buscar_fecha_inicio').addEventListener('change', filtrarTabla);
    document.getElementById('buscar_fecha_fin').addEventListener('change', filtrarTabla);
    </script>

    <!-- Tabla de pedidos -->
<div class="card p-3">
    <h4>Pedidos Registrados</h4>
    <div class="table-responsive">
    <table class="table table-hover table-sm mt-3 table-pedidos">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($pedidos) && !empty($pedidos)) {
                foreach ($pedidos as $ped) { ?>
                <tr>
                    <td><?= $ped['ped_id'] ?></td>
                    <td><?= htmlspecialchars($ped['cliente_nombre']) ?></td>
                    <td><?= $ped['fecha_pedido'] ?></td>
                    <td><?= number_format($ped['total'],2) ?></td>
                    <td>
                        <a href="index.php?action=listarDetallesPedido&id=<?= $ped['ped_id'] ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i> Ver</a>
                    </td>
                </tr>
            <?php } } else { ?>
                <tr><td colspan="5" class="text-center">No se encontraron pedidos registrados.</td></tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
</div>

<!-- Resultados de productos -->
<?php if (isset($productosPedido)) { ?>
    <?php if (!empty($productosPedido)) { ?>
    <div class="card p-3 mb-4">
        <h4>Productos del Pedido <?= htmlspecialchars($_GET['pedido_id'] ?? '') ?></h4>
        <div class="table-responsive">
        <table class="table table-hover table-sm mt-3">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productosPedido as $det) { 
                    $producto = $productoController->obtenerProductoPorId($det->getPro_id());
                ?>
                <tr>
                    <td><?= $det->getPdd_id() ?></td>
                    <td><?= htmlspecialchars($producto->getNombre()) ?></td>
                    <td><?= $det->getCantidad() ?></td>
                    <td>$<?= number_format($det->getPrecio(),2) ?></td>
                    <td>$<?= number_format($det->getValorTotal(),2) ?></td>
                </tr>
                <?php } ?>
                <tr class="fw-bold">
                    <td colspan="4" class="text-end">TOTAL:</td>
                    <td>$<?= number_format(array_sum(array_map(fn($d)=>$d->getValorTotal(),$productosPedido)),2) ?></td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
    <?php } else { ?>
        <div class="alert alert-info text-center">No se encontraron productos para el pedido seleccionado.</div>
    <?php } ?>
<?php } ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
