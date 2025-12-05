<!DOCTYPE HTML>
<html lang="es">
<head>
    <title>Taller de vehículos online</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="<?=DIRECTORIO_CSS_FRONTEND?>styles-login.css"/>
    <link rel="icon" href="<?=DIRECTORIO_IMG_FRONTEND?>logo-taller.jpg">
</head>
<body class="is-preload">

<!-- Header -->
<header id="header">
    <h1>Taller de vehículos online</h1>
    <p>Reserva tu cita desde esta web</p>
</header>

<!-- Signup Form -->
<form action="/user/login" method="post">
    <div id="signup-form">
        <input
                type="email"
                placeholder="Correo electrónico"
                id="email"
                name="email"
                required
        />
        <input type="text" name="nombre" id="nombre" placeholder="Nombre">
        <!--<input type="password" placeholder="Contraseña" id="passwd" name="passwd" value="<?=$passwd;?>" required />-->
        <input type="password" placeholder="Contraseña" id="passwd" name="passwd" required />
        <!--<p><small>La contraseña generada automáticamente es: <?=$passwd?></small></p>-->
        <div class="mb-3">
            <button type="submit" class="btn btn-secondary">Iniciar sesión</button>
        </div>
    </div>
</form>
<p class="error"><?php
    if(isset($error)){
        echo $error;
    } ?>
</p>
<!-- Footer -->
<footer id="footer">
    <ul class="copyright">
        <li>&copy; Untitled.</li><li>Credits: <a href="#">Taller de vehículos</a></li>
    </ul>
</footer>

<!-- Scripts -->
<script src="<?=DIRECTORIO_JS_FRONTEND?>main.js"></script>

</body>
</html>