<?php

session_start();

$nombre = '';
$email = '';
$edad = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validar correo electrónico
    $email = filter_input(
        INPUT_POST,
        'email',
        FILTER_VALIDATE_EMAIL
    );

    // Validar edad
    $edad = filter_input(
        INPUT_POST,
        'edad',
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 18,
                'max_range' => 99
            ]
        ]
    );

    // Recibir y limpiar el nombre
    $nombre = filter_input(
        INPUT_POST,
        'nombre',
        FILTER_UNSAFE_RAW
    );

    // Guardar los errores en un arreglo
    if ($email === null || $email === false) {
        $errores[] = 'La dirección de correo electrónico no es válida.';
    }

    if ($edad === null || $edad === false) {
        $errores[] = 'Debe tener entre 18 y 99 años.';
    }

    if (!is_string($nombre) || trim($nombre) === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    // Si no existen errores
    if (empty($errores)) {

        $_SESSION['registro'] = [
            'nombre' => trim($nombre),
            'email' => $email,
            'edad' => $edad
        ];

        header('Location: resultado.php');
        exit;
    }

    // Recuperar los valores para mostrarlos en el formulario
    $nombre = is_string($_POST['nombre'] ?? null)
        ? $_POST['nombre'] : '';

    $email = is_string($_POST['email'] ?? null)
        ? $_POST['email'] : '';

    $edad = is_string($_POST['edad'] ?? null)
        ? $_POST['edad'] : '';
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro al boletín</title>
</head>
<body>

    <h1>Formulario de registro al boletín</h1>

    <p>Solo para mayores de 18 años</p>

    <?php if (!empty($errores)): ?>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <form action="form.php" method="POST">

        <label for="nombre">Nombre completo:</label>
        <br>
        <input type="text" id="nombre" name="nombre"
               value="<?= htmlspecialchars($nombre ?? '') ?>">

        <br><br>

        <label for="email">Dirección de correo electrónico:</label>
        <br>
        <input type="text" id="email" name="email"
               value="<?= htmlspecialchars($email ?? '') ?>">

        <br><br>

        <label for="edad">Edad:</label>
        <br>
        <input type="text" id="edad" name="edad"
               value="<?= htmlspecialchars((string) ($edad ?? '')) ?>">

        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>