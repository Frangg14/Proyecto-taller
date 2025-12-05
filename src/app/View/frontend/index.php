<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller de Vehículos Online</title>
    <link rel="icon" href="<?=DIRECTORIO_IMG_FRONTEND?>logo-taller.jpg">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="<?=DIRECTORIO_CSS_FRONTEND?>style.css">
</head>
<body>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">
            <strong>Taller Online</strong>
        </a>
    </div>
</nav>

<!-- Sección principal -->
<div class="hero-section bg-light py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Taller de Vehículos Online</h1>
        <p class="lead">
            Reserva tu plaza para revisión, vende tu vehículo o encuentra el auto ideal para ti.
        </p>

        <!-- Botones principales -->
        <div class="mt-4">
            <a href="/login" class="btn btn-success btn-lg mx-2">Iniciar Sesión</a>
            <a href="/register" class="btn btn-primary btn-lg mx-2">Registrarse</a>
        </div>
    </div>
</div>

<!-- Sección de servicios -->
<div class="container my-5">
    <h2 class="text-center mb-4">Nuestros Servicios</h2>
    <div class="row text-center">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Reservas Online</h5>
                    <p class="card-text">Agenda tu revisión sin esperas ni filas.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Compra y Venta</h5>
                    <p class="card-text">Encuentra vehículos de calidad o vende el tuyo.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Seguimiento en Tiempo Real</h5>
                    <p class="card-text">Sigue el estado de tu vehículo mientras está en taller.</p>
                </div>
            </div>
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