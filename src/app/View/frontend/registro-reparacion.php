<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Reparación - Taller Online</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="<?=DIRECTORIO_CSS_FRONTEND?>style.css">
</head>
<body>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Taller Online</a>
        <div class="ms-auto">
            <a class="btn btn-outline-light" href="/">Inicio</a>
        </div>
    </div>
</nav>

<!-- Contenido principal -->
<div class="container my-5">
    <h2 class="text-center mb-4">Registrar Reparación</h2>
    <p class="text-center text-muted">Completa los datos la reparación.</p>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="/reparacion/login" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="costo" class="form-label">Costo</label>
                    <input type="number" class="form-control" id="costo" name="costo" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripcion</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" required>
                </div>

                <div class="mb-3">
                    <label for="fechaInicio" class="form-label">Fecha inicio</label>
                    <input type="date" class="form-control" id="fechaInicio" name="fechaInicio" required>
                </div>

                <div class="mb-3">
                    <label for="fechaFin" class="form-label">Fecha final (prevista)</label>
                    <input type="date" class="form-control" id="fechaFin" name="fechaFin" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Registrar Reparación</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Pie de página -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 Taller de Vehículos Online. Todos los derechos reservados.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>