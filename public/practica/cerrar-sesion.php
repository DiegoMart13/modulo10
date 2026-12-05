<?php

// Obtener la fecha y hora actual
$fecha = time();

// Crear los parámetros de la URL
$parametros = [
    'finalizada' => $fecha
];

// Construir la cadena de consulta
$query = http_build_query($parametros);

// Construir la URL
$login_url = "login-form.php?" . $query;

// Redireccionar al formulario
header('Location: ' . $login_url);
exit;