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

    <h1>Registro exitoso</h1>

    <ul>
        <li>
            <strong>Email:</strong>
            <?= htmlspecialchars($registro['email']) ?>
        </li>

        <li>
            <strong>Edad:</strong>
            <?= $registro['edad'] ?>
        </li>

        <li>
            <strong>Nombre:</strong>
            <?= htmlspecialchars($registro['nombre']) ?>
        </li>
    </ul>

    <a href="form.php">Volver al formulario</a>

</body>
</html>