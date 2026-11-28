<?php

session_start();

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recuperar los datos del formulario
    $newPassword = filter_input(INPUT_POST, 'password');
    $confirmPassword = filter_input(INPUT_POST, 'confirmPassword');

    // Verificar que sean cadenas de texto
    $newPassword = is_string($newPassword) ? $newPassword : '';
    $confirmPassword = is_string($confirmPassword) ? $confirmPassword : '';

    // Expresión regular
    $regexNewPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}\z/u';

    // Validar contraseña obligatoria
    if ($newPassword === '') {

        $errores[] = 'La nueva contraseña es obligatoria.';

    } elseif (preg_match($regexNewPassword, $newPassword) !== 1) {

        $errores[] = 'La contraseña no cumple con los requisitos.';

    }

    // Validar confirmación
    if ($confirmPassword === '') {

        $errores[] = 'Debes confirmar tu contraseña.';

    } elseif ($newPassword !== $confirmPassword) {

        $errores[] = 'Las contraseñas no coinciden.';

    }

    // Si no existen errores
    if (empty($errores)) {

        $_SESSION['password_registrado'] = true;

        header('Location: resultado.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear contraseña</title>
</head>
<body>

    <h1>Formulario para crear contraseñas</h1>

    <?php if (!empty($errores)): ?>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <form action="form.php" method="POST">

        <label for="password">Crea tu contraseña:</label>
        <br>
        <input type="password" id="password" name="password">

        <br><br>

        <label for="confirmPassword">Confirma tu contraseña:</label>
        <br>
        <input type="password" id="confirmPassword"
               name="confirmPassword">

        <br><br>

        <p>Ayuda: La contraseña debe contener:</p>

        <ul>
            <li>Al menos una letra minúscula.</li>
            <li>Al menos una letra mayúscula.</li>
            <li>Al menos un número.</li>
            <li>Al menos un carácter especial.</li>
            <li>No contener espacios ni saltos de línea.</li>
            <li>Tener entre 8 y 24 caracteres.</li>
        </ul>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>