<?php

session_start();

$errores = $_SESSION['errores'] ?? [];

unset($_SESSION['errores']);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Transformar datos</title>
</head>
<body>

    <h1>Transformar datos</h1>

    <form action="procesar.php" method="POST">

        <label for="correo">
            Correo electrónico:
        </label>

        <br>

        <input
            type="text"
            name="correo"
            id="correo"
        >

        <?php if (isset($errores['correo'])): ?>

            <div style="color: red;">
                <?php echo htmlspecialchars($errores['correo']); ?>
            </div>

        <?php endif; ?>

        <br><br>

        <label for="clave">
            Clave numérica:
        </label>

        <br>

        <input
            type="text"
            name="clave"
            id="clave"
        >

        <?php if (isset($errores['clave'])): ?>

            <div style="color: red;">
                <?php echo htmlspecialchars($errores['clave']); ?>
            </div>

        <?php endif; ?>

        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>