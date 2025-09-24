<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?php echo isset($pedido) ? 'Editar Pedido' : 'Nuevo Pedido'; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .product-row { margin-bottom: 10px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; background-color: #f9f9f9; position: relative; }
    .remove-product { cursor:pointer; color:red; font-weight:bold; position:absolute; top:5px; right:5px; }
    .stock-info { font-size: 0.9em; color:green; margin-top:5px; }
    .product-section-label { font-weight:bold; margin-bottom:5px; }
</style>
</head>
<body>
<div class="container mt-4">
<h1><?php echo isset($pedido) ? 'Editar Pedido' : 'Nuevo Pedido'; ?></h1>

<?php if (!empty($error)) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>

<form method="post" id="pedido-form" action="index.php?action=<?php echo isset($pedido) ? 'actualizarPedido' : 'guardarPedido'; ?>">
    <?php if (isset($pedido)) { ?>
        <input type="hidden" name="ped_id" value="<?= $pedido['ped_id'] ?>">
    <?php } ?>

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cli_id" class="form-select" required>
            <option value="">Seleccione un cliente</option>
            <?php foreach ($clientes as $c) { ?>
                <option value="<?= $c->getCli_id() ?>" <?= isset($pedido) && $pedido['cli_id']==$c->getCli_id()?'selected':'' ?>>
                    <?= htmlspecialchars($c->getNombre()) ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <div class="product-section-label">Productos</div>
        <div id="product-section">
            <?php 
            $prodRows = isset($productosPedido) ? $productosPedido : [[]];
            foreach ($prodRows as $i => $pRow) { ?>
            <div class="product-row" data-index="<?= $i ?>">
                <span class="remove-product" onclick="removeProduct(this)">×</span>
                <div class="row g-2">
                    <div class="col-md-5">
                        <select name="productos[<?= $i ?>][pro_id]" class="form-select product-select" required>
                            <option value="">Seleccione un producto</option>
                            <?php foreach ($productos as $p) { 
                                $selected = (isset($pRow['pro_id']) && $pRow['pro_id']==$p->getPro_id())?'selected':''; ?>
                                <option value="<?= $p->getPro_id() ?>" data-stock="<?= $p->getStock() ?>" <?= $selected ?>>
                                    <?= htmlspecialchars($p->getNombre()) ?> (Stock: <?= $p->getStock() ?>)
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="productos[<?= $i ?>][cantidad]" class="form-control cantidad-input" min="1" required value="<?= $pRow['cantidad'] ?? '' ?>">
                    </div>
                    <div class="col-md-4 stock-info">Stock: <span class="stock-number">0</span></div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <button type="button" id="add-product" class="btn btn-secondary mb-3"><i class="bi bi-plus"></i> Agregar Producto</button>
    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
    <a href="index.php?action=listarPedidos" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
</form>
</div>

<script>
let productIndex = <?= count($prodRows) ?>;

// Función para actualizar stock y validar cantidad
function updateStockDisplay(row){
    const select = row.querySelector('.product-select');
    const input = row.querySelector('.cantidad-input');
    const stockSpan = row.querySelector('.stock-number');

    function setStock() {
        const stock = parseInt(select.selectedOptions[0].dataset.stock || 0);
        stockSpan.textContent = stock;
        if(parseInt(input.value) > stock) input.value = stock;
        updateProductOptions(); // Bloquear productos ya seleccionados
    }

    setStock();
    select.addEventListener('change', setStock);
    input.addEventListener('input', ()=> {
        const stock = parseInt(select.selectedOptions[0].dataset.stock||0);
        if(parseInt(input.value)>stock){
            alert(`Stock insuficiente! Solo hay ${stock} unidades disponibles.`);
            input.value = stock;
        }
    });
}

// Bloquear productos repetidos
function updateProductOptions() {
    const selectedProducts = Array.from(document.querySelectorAll('select.product-select'))
        .map(sel => sel.value)
        .filter(val => val !== '');

    document.querySelectorAll('select.product-select').forEach(sel => {
        Array.from(sel.options).forEach(opt => {
            if (selectedProducts.includes(opt.value) && opt.value !== sel.value) {
                opt.disabled = true;
            } else {
                opt.disabled = false;
            }
        });
    });
}

// Agregar nuevo producto
document.getElementById('add-product').addEventListener('click', ()=> {
    const productSection = document.getElementById('product-section');

    // Verificar productos disponibles
    const available = Array.from(document.querySelectorAll('select.product-select option'))
        .some(opt => !opt.disabled && opt.value !== '');
    if (!available) {
        alert('No hay más productos disponibles para agregar.');
        return;
    }

    const newRow = document.createElement('div');
    newRow.className = 'product-row';
    newRow.setAttribute('data-index', productIndex);
    newRow.innerHTML = `
        <span class="remove-product" onclick="removeProduct(this)">×</span>
        <div class="row g-2">
            <div class="col-md-5">
                <select name="productos[${productIndex}][pro_id]" class="form-select product-select" required>
                    <option value="">Seleccione un producto</option>
                    <?php foreach($productos as $p){ ?>
                        <option value="<?= $p->getPro_id() ?>" data-stock="<?= $p->getStock() ?>">
                            <?= htmlspecialchars($p->getNombre()) ?> (Stock: <?= $p->getStock() ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="productos[${productIndex}][cantidad]" class="form-control cantidad-input" min="1" required placeholder="Cantidad">
            </div>
            <div class="col-md-4 stock-info">Stock: <span class="stock-number">0</span></div>
        </div>
    `;
    productSection.appendChild(newRow);
    updateStockDisplay(newRow);
    productIndex++;
});

// Eliminar producto
function removeProduct(el){
    el.closest('.product-row').remove();
    updateProductOptions(); // Rehabilitar producto eliminado
    if(document.querySelectorAll('.product-row').length==0){
        // Siempre dejar una fila vacía si se eliminan todas
        document.getElementById('add-product').click();
    }
}

// Inicializar filas existentes
document.querySelectorAll('.product-row').forEach(updateStockDisplay);

</script>
</body>
</html>
