<?php

date_default_timezone_set('America/Mexico_City');

$finalizada = filter_input(
    INPUT_GET,
    'finalizada',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$mensaje = '';

if ($finalizada !== null && $finalizada !== false) {

    $fecha = date('d/m/Y', $finalizada);
    $hora = date('H:i:s', $finalizada);

    $mensaje = "Sesión finalizada correctamente el $fecha a las $hora";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h1>Iniciar sesión</h1> 

        <?php if ($mensaje !== ''): ?>

        <p style="color: green;">
            <?php echo htmlspecialchars($mensaje); ?>
        </p>

    <?php endif; ?>

    <form method="post" action="iniciar-sesion.php">

        <p>
            <label for="usuario">Login</label>
            <br>
            <input type="text" id="usuario" name="usuario">
        </p>

        <p>
            <label for="clave">Password</label>
            <br>
            <input type="password" id="clave" name="clave">
        </p>

        <p>
            <button type="submit">Ingresar</button>
        </p>

    </form>

</body>
</html>