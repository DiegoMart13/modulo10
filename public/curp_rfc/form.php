<?php

session_start();

$errores = [];
$curp = '';
$rfc = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recuperar los datos del formulario
    $curp = filter_input(INPUT_POST, 'curp');
    $rfc = filter_input(INPUT_POST, 'rfc');

    // Convertir a mayúsculas y eliminar espacios
    $curp = is_string($curp) ? strtoupper(trim($curp)) : '';
    $rfc = is_string($rfc) ? strtoupper(trim($rfc)) : '';

    // Expresiones regulares
    $patronCurp = '/^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[A-Z0-9][0-9]$/';

    $patronRfc = '/^[A-ZÑ&]{4}[0-9]{6}([A-Z0-9]{3})?$/u';

    // Validar CURP
    if ($curp === '') {
        $errores[] = 'La CURP es obligatoria.';
    } elseif (!preg_match($patronCurp, $curp)) {
        $errores[] = 'La CURP no es válida.';
    }

    // Validar RFC
    if ($rfc === '') {
        $errores[] = 'El RFC es obligatorio.';
    } elseif (!preg_match($patronRfc, $rfc)) {
        $errores[] = 'El RFC no es válido.';
    }

    // Si no existen errores
    if (empty($errores)) {

        $_SESSION['registro'] = [
            'curp' => $curp,
            'rfc' => $rfc
        ];

        header('Location: resultado.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de CURP y RFC</title>
</head>
<body>

    <h1>Formulario de registro con CURP y RFC</h1>

    <?php if (!empty($errores)): ?>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <form action="form.php" method="POST">

        <label for="curp">CURP:</label>
        <br>
        <input type="text" id="curp" name="curp"
               value="<?= htmlspecialchars($curp) ?>">

        <br><br>

        <label for="rfc">RFC:</label>
        <br>
        <input type="text" id="rfc" name="rfc"
               value="<?= htmlspecialchars($rfc) ?>">

        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>