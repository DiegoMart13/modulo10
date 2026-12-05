<?php
session_name('SESION_PRACTICA');
session_start();
?>

<h1>La página inició una sesión</h1>

Acceso a la cookie desde JS:

<b id="resultado"></b>

<script>
    const visible = document.cookie
        .split(';')
        .some(cookie =>
            cookie.trim().startsWith('SESION_PRACTICA=')
        );

    document.getElementById('resultado').textContent =
        visible ? 'Cookie visible' : 'Cookie no accesible';
</script>