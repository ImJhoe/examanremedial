<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title><?php echo isset($cliente) ? 'Editar Cliente' : 'Listado de Clientes / Nuevo Cliente'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            margin-top: 20px;
        }
        .form-label {
            font-weight: 500;
        }
        .table thead {
            background-color: #0d6efd;
            color: white;
        }
        .btn-custom {
            min-width: 100px;
        }
    </style>
</head>
<body>
<div class="container mt-4">

    <h1 class="mb-4"><i class="bi bi-person-circle"></i> <?php echo isset($cliente) ? 'Editar Cliente' : 'Listado de Clientes / Nuevo Cliente'; ?></h1>

    <!-- Formulario -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form id="clienteForm" action="index.php?action=<?php echo isset($cliente) ? 'actualizarCliente' : 'guardarCliente'; ?>" method="post" novalidate>
                <?php if (isset($cliente)) { ?>
                    <input type="hidden" name="cli_id" value="<?php echo $cliente->getCli_id(); ?>">
                <?php } ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo isset($cliente) ? htmlspecialchars($cliente->getNombre()) : ''; ?>" required maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?php echo isset($cliente) ? htmlspecialchars($cliente->getEmail()) : ''; ?>" required maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label for="celular" class="form-label">Celular</label>
                        <input type="text" name="celular" id="celular" class="form-control" value="<?php echo isset($cliente) ? htmlspecialchars($cliente->getCelular()) : ''; ?>" required pattern="\d{10}" maxlength="10" minlength="10" placeholder="10 dígitos">
                    </div>
                    <div class="col-md-6">
                        <label for="cedula" class="form-label">Cédula</label>
                        <input type="text" name="cedula" id="cedula" class="form-control" value="<?php echo isset($cliente) ? htmlspecialchars($cliente->getCedula()) : ''; ?>" required pattern="\d{10}" maxlength="10" minlength="10" placeholder="10 dígitos">
                    </div>
                    <div class="col-md-6">
                        <label for="contrasena" class="form-label"><?php echo isset($cliente) ? 'Nueva Contraseña (dejar vacío para no cambiar)' : 'Contraseña'; ?></label>
                        <input type="password" name="contrasena" id="contrasena" class="form-control" <?php echo !isset($cliente) ? 'required' : ''; ?> minlength="6">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-custom"><i class="bi bi-save"></i> Guardar</button>
                    <a href="index.php?action=dashboard" class="btn btn-secondary btn-custom"><i class="bi bi-arrow-left"></i> Volver</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Clientes -->
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Celular</th>
                        <th>Cédula</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($clientes) && is_array($clientes) && !empty($clientes)) { ?>
                        <?php foreach ($clientes as $cli) { ?>
                            <tr>
                                <td><?php echo $cli->getCli_id(); ?></td>
                                <td><?php echo htmlspecialchars($cli->getNombre()); ?></td>
                                <td><?php echo htmlspecialchars($cli->getEmail()); ?></td>
                                <td><?php echo htmlspecialchars($cli->getCelular()); ?></td>
                                <td><?php echo htmlspecialchars($cli->getCedula()); ?></td>
                                <td>
                                    <a href="index.php?action=editarCliente&id=<?php echo $cli->getCli_id(); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Editar</a>
                                    <a href="index.php?action=eliminarCliente&id=<?php echo $cli->getCli_id(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar este cliente?');"><i class="bi bi-trash"></i> Eliminar</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">No se encontraron clientes registrados.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Validación extra antes de enviar
    const form = document.getElementById('clienteForm');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            alert('Por favor, complete todos los campos correctamente (Celular y Cédula deben tener 10 dígitos).');
        }
        form.classList.add('was-validated');
    });
</script>
</body>
</html>
