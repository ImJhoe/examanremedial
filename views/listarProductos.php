<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title><?php echo isset($producto) ? 'Editar Producto' : 'Listado de Productos / Nuevo Producto'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <h1><i class="bi bi-box"></i> <?php echo isset($producto) ? 'Editar Producto' : 'Listado de Productos / Nuevo Producto'; ?></h1>

    <!-- Formulario para Nuevo/Editar Producto -->
    <form action="index.php?action=<?php echo isset($producto) ? 'actualizarProducto' : 'guardarProducto'; ?>" method="post" class="mb-4">
        <?php if (isset($producto) ) { ?>
            <input type="hidden" name="pro_id" value="<?php echo $producto->getPro_id(); ?>">
        <?php } ?>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo isset($producto) ? htmlspecialchars($producto->getNombre()) : ''; ?>" required maxlength="255">
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="<?php echo isset($producto) ? $producto->getPrecio() : ''; ?>" required>
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" name="stock" id="stock" class="form-control" value="<?php echo isset($producto) ? $producto->getStock() : ''; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
        <a href="index.php?action=dashboard" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </form>

    <!-- Tabla de Productos -->
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($productos) && is_array($productos) && !empty($productos)) { ?>
                <?php foreach ($productos as $prod) { ?>
                    <tr>
                        <td><?php echo $prod->getPro_id(); ?></td>
                        <td><?php echo htmlspecialchars($prod->getNombre()); ?></td>
                        <td><?php echo number_format($prod->getPrecio(), 2); ?></td>
                        <td><?php echo $prod->getStock(); ?></td>
                        <td>
                            <a href="index.php?action=editarProducto&id=<?php echo $prod->getPro_id(); ?>" class="btn btn-secondary btn-sm">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <a href="index.php?action=eliminarProducto&id=<?php echo $prod->getPro_id(); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro de eliminar este producto?');">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No se encontraron productos registrados.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>