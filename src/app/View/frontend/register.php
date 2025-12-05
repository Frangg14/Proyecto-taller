<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <h2>Registro de Usuario</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="passwd">Contraseña</label>
                <input type="password" name="passwd" id="passwd" class="form-control" required>
            </div>
            <p>Otros datos (Opcional)</p>
            <div class="mb-3">
                <label for="direccion">Direccion</label>
                <input type="text" name="direccion" id="direccion" class="form-control" />
            </div>
            <div class="mb-3">
                <label>Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="form-control" />
            </div>
            <button type="submit" class="btn btn-primary">Registrar</button>
        </form>
    </div>
</body>
</html>