<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?php echo isset($pedido) ? 'Editar Pedido' : 'Nuevo Pedido'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f6fa;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .product-row {
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 10px;
            background-color: #fff;
            position: relative;
        }

        .remove-product {
            cursor: pointer;
            color: #dc3545;
            font-weight: bold;
            position: absolute;
            top: 5px;
            right: 10px;
        }

        .stock-info {
            font-size: 0.9em;
            color: #198754;
            margin-top: 5px;
        }

        .btn-primary {
            background-color: #0062cc;
            border: none;
        }

        .btn-primary:hover {
            background-color: #004a99;
        }

        table {
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>
    <div class="container py-4">

        <div class="card p-4 mb-4">
            <h2 class="mb-3"><i class="bi bi-cart"></i> <?php echo isset($pedido) ? 'Editar Pedido' : 'Nuevo Pedido'; ?></h2>

            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php } ?>

            <form action="index.php?action=<?php echo isset($pedido) ? 'actualizarPedido' : 'guardarPedido'; ?>" method="post" id="pedido-form">
                <?php if (isset($pedido)) { ?>
                    <input type="hidden" name="ped_id" value="<?= $pedido['ped_id'] ?>">
                <?php } ?>

                <div class="mb-3">
                    <label for="cli_id" class="form-label">Cliente</label>
                    <select name="cli_id" id="cli_id" class="form-select" required>
                        <option value="">Seleccione un cliente</option>
                        <?php foreach ($clientes as $cliente) { ?>
                            <option value="<?= $cliente->getCli_id() ?>" <?= (isset($pedido) && $pedido['cli_id'] == $cliente->getCli_id()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cliente->getNombre()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div id="product-section" class="mb-3">
                    <label class="form-label">Productos</label>
                    <?php
                    $prodRows = isset($productosPedido) ? $productosPedido : [[]];
                    foreach ($prodRows as $i => $pRow) { ?>
                        <div class="product-row" data-index="<?= $i ?>">
                            <span class="remove-product" onclick="removeProduct(this)" style="<?= $i == 0 ? 'display:none;' : '' ?>">×</span>
                            <div class="row g-2 align-items-center">
                                <div class="col-md-6">
                                    <select name="productos[<?= $i ?>][pro_id]" class="form-select product-select" required>
                                        <option value="">Seleccione un producto</option>
                                        <?php foreach ($productos as $p) {
                                            $selected = (isset($pRow['pro_id']) && $pRow['pro_id'] == $p->getPro_id()) ? 'selected' : '';
                                        ?>
                                            <option value="<?= $p->getPro_id() ?>" data-stock="<?= $p->getStock() ?>" <?= $selected ?>>
                                                <?= htmlspecialchars($p->getNombre()) ?> (Stock: <?= $p->getStock() ?>)
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" name="productos[<?= $i ?>][cantidad]" class="form-control cantidad-input" min="1" required value="<?= $pRow['cantidad'] ?? '' ?>">
                                </div>
                                <div class="col-md-2 text-end stock-info">Stock: <span class="stock-number">0</span></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <button type="button" id="add-product" class="btn btn-outline-secondary mb-3"><i class="bi bi-plus"></i> Agregar Producto</button>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                    <a href="index.php?action=dashboard" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
                </div>
            </form>
        </div>

        <div class="card p-3">
            <h4>Pedidos Registrados</h4>
            <table class="table table-hover table-sm mt-3">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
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
                                <td><?= number_format($ped['total'], 2) ?></td>
                                <td><?= $ped['anulado'] ? 'Anulado' : 'Activo' ?></td>
                                <td>
                                    <?php if (!$ped['anulado']) { ?>
                                        <a href="index.php?action=editarPedido&id=<?= $ped['ped_id'] ?>" class="btn btn-sm btn-secondary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?action=anularPedido&id=<?= $ped['ped_id'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('¿Seguro de anular este pedido?');">
                                            <i class="bi bi-x-circle"></i>
                                        </a>
                                        <?php } ?>
                                        
                                        <?php if ($ped['estado'] != 'F') { ?>
                                            <a href="index.php?action=eliminarPedido&id=<?= $ped['ped_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar lógicamente este pedido?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                            <?php } ?>

                                    <a href="index.php?action=listarDetallesPedido&id=<?= $ped['ped_id'] ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>

                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">No se encontraron pedidos registrados.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let productIndex = <?= count($prodRows) ?>;

        // Funciones JS para stock y productos duplicados
        function updateStockDisplay(row) {
            const select = row.querySelector('select.product-select');
            const input = row.querySelector('input.cantidad-input');
            const stockSpan = row.querySelector('.stock-number');

            function setStock() {
                const stock = parseInt(select.selectedOptions[0].dataset.stock || 0);
                stockSpan.textContent = stock;
                if (parseInt(input.value) > stock) input.value = stock;
                updateProductOptions();
            }

            setStock();
            select.addEventListener('change', setStock);
            input.addEventListener('input', () => {
                const stock = parseInt(select.selectedOptions[0].dataset.stock || 0);
                if (parseInt(input.value) > stock) {
                    alert(`¡Stock insuficiente! Solo hay ${stock} unidades disponibles.`);
                    input.value = stock;
                }
            });
        }

        function updateProductOptions() {
            const selectedProducts = Array.from(document.querySelectorAll('select.product-select')).map(sel => sel.value).filter(v => v !== '');
            document.querySelectorAll('select.product-select').forEach(sel => {
                Array.from(sel.options).forEach(opt => {
                    opt.disabled = selectedProducts.includes(opt.value) && opt.value !== sel.value;
                });
            });
        }

        document.getElementById('add-product').addEventListener('click', () => {
            const section = document.getElementById('product-section');
            const available = Array.from(document.querySelectorAll('select.product-select option')).some(opt => !opt.disabled && opt.value !== '');
            if (!available) {
                alert('No hay más productos disponibles.');
                return;
            }

            const row = document.createElement('div');
            row.className = 'product-row';
            row.setAttribute('data-index', productIndex);
            row.innerHTML = `
        <span class="remove-product" onclick="removeProduct(this)">×</span>
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <select name="productos[${productIndex}][pro_id]" class="form-select product-select" required>
                    <option value="">Seleccione un producto</option>
                    <?php foreach ($productos as $p) { ?>
                    <option value="<?= $p->getPro_id() ?>" data-stock="<?= $p->getStock() ?>"><?= htmlspecialchars($p->getNombre()) ?> (Stock: <?= $p->getStock() ?>)</option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="productos[${productIndex}][cantidad]" class="form-control cantidad-input" min="1" required placeholder="Cantidad">
            </div>
            <div class="col-md-2 text-end stock-info">Stock: <span class="stock-number">0</span></div>
        </div>
    `;
            section.appendChild(row);
            updateStockDisplay(row);
            productIndex++;
            document.querySelectorAll('.remove-product').forEach(el => el.style.display = 'inline');
        });

        function removeProduct(el) {
            el.closest('.product-row').remove();
            const rows = document.querySelectorAll('.product-row');
            if (rows.length === 1) rows[0].querySelector('.remove-product').style.display = 'none';
            updateProductOptions();
        }

        document.querySelectorAll('.product-row').forEach(updateStockDisplay);
    </script>
</body>

</html>