<?php

$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana(123)@ noexiste.mail.com.mx',
    'pedro@@mail.com.mx',
    'victoria@mail.com.mx',
    '@mail.com.mx',
    'felix_jk@mail.com.mx\n',
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx,',
];

$procesados = [];

foreach ($correos as $correo) {

    // Limpiar correo
    $limpio = filter_var($correo, FILTER_SANITIZE_EMAIL);

    // Validar correo original
    $validado = filter_var($correo, FILTER_VALIDATE_EMAIL);

    // Validar correo limpio
    $validadoLimpio = filter_var($limpio, FILTER_VALIDATE_EMAIL);

    // Determinar estatus
    if ($validado !== false) {
        $estatus = "OK";
    } elseif ($validadoLimpio !== false) {
        $estatus = "REVISAR";
    } else {
        $estatus = "INVALIDO";
    }

    // Crear registro
    $revisado = [
        'original' => $correo,
        'limpio' => $limpio,
        'valido' => $validado,
        'estatus' => $estatus
    ];

    // Guardar registro
    $procesados[] = $revisado;
}

?>

<style>
    .OK {
        background-color: #38761d;
        color: white;
        font-weight: bold;
        text-align: center;
    }

    .REVISAR {
        background-color: #f39c12;
        color: white;
        font-weight: bold;
        text-align: center;
    }

    .INVALIDO {
        background-color: #c0392b;
        color: white;
        font-weight: bold;
        text-align: center;
    }
</style>

<h1>Limpiar correos</h1>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Original</th>
            <th>Limpio</th>
            <th>Validado</th>
            <th>Estatus</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($procesados as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['original']); ?></td>
                <td><?php echo htmlspecialchars($r['limpio']); ?></td>
                <td><?php echo htmlspecialchars($r['valido']); ?></td>
                <td class="<?php echo $r['estatus']; ?>">
                    <?php echo $r['estatus']; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>