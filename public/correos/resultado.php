<?php

session_start();

// Comprobar que existan resultados
if (!isset($_SESSION['resultado'])) {
    header('Location: form.php');
    exit;
}

// Recuperar los resultados
$resultado = $_SESSION['resultado'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

    <h1>Datos transformados</h1>

    <p>
        <b>Correo electrónico:</b>
        <?php echo htmlspecialchars($resultado['correo']); ?>
    </p>

    <p>
        <b>Clave numérica:</b>
        <?php echo htmlspecialchars($resultado['clave']); ?>
    </p>

    <a href="form.php">Regresar al formulario</a>

</body>
</html>