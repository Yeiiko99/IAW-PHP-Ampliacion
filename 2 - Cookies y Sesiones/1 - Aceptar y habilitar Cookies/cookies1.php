<?php
// Code by Yeico
// Comprobar si se ha aceptado
if(isset($_GET['aceptar'])) {
    // Definimos la caducid por un año
    $fechaTareaExpira = time() + (60 * 60 * 24 * 365);
    // Crea una cookie llamada cookieYeico
    setcookie('cookieYeico', '1', $fechaTareaExpira);
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>
<body>
    <div>
        <?php
// Code by Yeico
if (!isset($_GET['aceptar']) && !isset($_COOKIE['cookieYeico'])): ?>
            <!-- Mensaje de cookies -->
            <div class="cookies">
                <h2>Cookies</h2>
                <p>Acepta las cookies para guardar tus preferencias</p>
                <a href="?aceptar=1">Aceptar</a>
            </div>
        <?php
// Code by Yeico
endif; ?>
    </div>
</body>
</html>