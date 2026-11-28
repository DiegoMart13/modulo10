<?php

session_start();

if (empty($_SESSION['password_registrado'])) {

    header('Location: form.php');
    exit;
}

unset($_SESSION['password_registrado']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>

    <h1>Contraseña registrada exitosamente</h1>

    <p>La contraseña cumple con todos los requisitos.</p>

    <a href="form.php">Volver al formulario</a>

</body>
</html>