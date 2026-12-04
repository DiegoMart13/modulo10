<?php

$comentario = "";
$error = "";
$enviado = false;

$etiquetasPermitidas = '<b><i><p><br><ul><ol><li>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $comentario = $_POST['comentario'] ?? "";

    if (!is_string($comentario)) {
        $comentario = "";
    }

    $comentarioLimpio = strip_tags(
        $comentario,
        $etiquetasPermitidas
    );

    if (trim($comentario) === "") {

        $error = "El comentario es obligatorio";

    } elseif ($comentario !== $comentarioLimpio) {

        $error = "Solo se permiten las etiquetas enlistadas";

    } elseif (preg_match(
        '~[<>]~',
        preg_replace(
            '~</?(?:b|i|p|br|ul|ol|li)\s*/?>~i',
            '',
            $comentario
        )
    )) {

        $error = "Solo se permiten las etiquetas enlistadas";
    }

    if ($error === "") {
        $enviado = true;
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comentarios</title>
</head>
<body>

    <?php if ($enviado): ?>

        <h1>Gracias por tu comentario</h1>

        <div>
            <?php echo $comentarioLimpio; ?>
        </div>

        <p>
            <a href="index.php">Regresar al formulario</a>
        </p>

    <?php else: ?>

        <h1>Comentarios</h1>

        <form method="POST">

            <label for="comentario">
                Ingresa un comentario:
            </label>

            <br><br>

            <textarea
                name="comentario"
                id="comentario"
                rows="6"
                cols="70"
            ><?php echo htmlspecialchars($comentario); ?></textarea>

            <?php if ($error !== ""): ?>

                <div style="color: red;">
                    <?php echo $error; ?>
                </div>

            <?php endif; ?>

            <p>
                <i>
                    Se permiten las siguientes etiquetas:
                    &lt;b&gt;&lt;i&gt;&lt;p&gt;&lt;br&gt;&lt;ul&gt;&lt;ol&gt;&lt;li&gt;
                </i>
            </p>

            <button type="submit">Enviar</button>

        </form>

    <?php endif; ?>

</body>
</html>