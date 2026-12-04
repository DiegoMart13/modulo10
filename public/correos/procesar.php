<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Validar correo electrónico
$correo = filter_input(
    INPUT_POST,
    'correo',
    FILTER_VALIDATE_EMAIL
);

// Validar clave numérica
$clave = filter_input(
    INPUT_POST,
    'clave',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 999999
        ]
    ]
);

// Arreglo para almacenar errores
$errores = [];

// Validar correo
if (empty($_POST['correo'])) {

    $errores['correo'] = "El correo es obligatorio";

} elseif ($correo === false || $correo === null) {

    $errores['correo'] = "El correo electrónico no es válido";
}

// Validar clave
if (($_POST['clave'] ?? '') === '') {

    $errores['clave'] = "La clave es obligatoria";

} elseif ($clave === false || $clave === null) {

    $errores['clave'] = "La clave debe ser un entero positivo de máximo 6 cifras";
}

// Comprobar si existen errores
if (!empty($errores)) {

    $_SESSION['errores'] = $errores;

    header('Location: form.php', true, 303);
    exit;
}

// Transformar los datos
$correoTransformado = strtolower($correo);

$claveTransformada = str_pad(
    (string) $clave,
    6,
    '0',
    STR_PAD_LEFT
);

// Guardar los resultados en la sesión
$_SESSION['resultado'] = [
    'correo' => $correoTransformado,
    'clave' => $claveTransformada
];

// Redireccionar a la página de resultados
header('Location: resultado.php', true, 303);
exit;