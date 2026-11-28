<?php

session_start();

if (!isset($_SESSION['registro'])) {
    header('Location: form.php');
    exit;
}

$registro = $_SESSION['registro'];

unset($_SESSION['registro']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>

    <h1>Registro de CURP y RFC exitoso</h1>

    <ul>
        <li>
            <strong>CURP:</strong>
            <?= htmlspecialchars($registro['curp']) ?>
        </li>

        <li>
            <strong>RFC:</strong>
            <?= htmlspecialchars($registro['rfc']) ?>
        </li>
    </ul>

    <a href="form.php">Volver al formulario de captura</a>

</body>
</html>