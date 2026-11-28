
<?php

$planetas = [
    [
        'nombre' => 'Mercurio',
        'descripcion' => 'Mercurio es el planeta más cercano al Sol y el más pequeño del sistema solar, con un diámetro aproximado de 4,879 a 4,880 km.'
    ],
    [
        'nombre' => 'Venus',
        'descripcion' => ' es el segundo planeta más cercano al Sol y el más caliente del sistema solar, con temperaturas superficiales cercanas a los 465 °C debido a un efecto invernadero extremo. Tiene un tamaño y una estructura rocosa muy parecidos a los de la Tierra, pero carece de lunas y gira en sentido contrario a la mayoría de los planetas.'
    ],
    [
        'nombre' => 'Tierra',
        'descripcion' => 'La Tierra es el tercer planeta desde el Sol, el mayor de los planetas rocosos del sistema solar y el único cuerpo astronómico donde se conoce la existencia de vida.'
    ],
    [
        'nombre' => 'Marte',
        'descripcion' => 'es el cuarto planeta del Sistema Solar desde el Sol y un planeta rocoso conocido como el «planeta rojo» por el óxido de hierro de su superficie. Tiene un diámetro de unos 6.779 a 6.792 km, una gravedad superficial cercana a los 3,71–3,73 m/s² (alrededor del 38 % de la terrestre) y dos lunas pequeñas: Fobos y Deimos.'
    ],
    [
        'nombre' => 'Júpiter',
        'descripcion' => 'es el quinto planeta desde el Sol y el más grande y masivo del Sistema Solar, formado principalmente por hidrógeno y helio sin una superficie sólida definida'
    ],
    [
        'nombre' => 'Saturno',
        'descripcion' => 'es el sexto planeta del Sistema Solar desde el Sol y el segundo más grande y masivo después de Júpiter. Es un gigante gaseoso compuesto principalmente de hidrógeno y helio, famoso por su amplio sistema de anillos de hielo y roca.'
    ],
    [
        'nombre' => 'Urano',
        'descripcion' => ' es el séptimo planeta del sistema solar y un gigante helado con una inclinación axial extrema de casi 98°, lo que hace que gire prácticamente de lado. Fue descubierto con telescopio por William Herschel el 13 de marzo de 1781.'
    ],
    [
        'nombre' => 'Neptuno',
        'descripcion' => ' es el octavo planeta del sistema solar y el más lejano del Sol, a unos 4,500 millones de kilómetros (unas 30 unidades astronómicas). Es un gigante de hielo descubierto en 1846 mediante cálculos matemáticos antes de ser observado directamente.'
    ]
];

$planetaElegido = $_GET['planeta'] ?? null;

$esValido = is_string($planetaElegido)
    && array_key_exists($planetaElegido, $planetas);

if ($esValido) {
    $nombre = $planetas[$planetaElegido]['nombre'];
    $descripcion = $planetas[$planetaElegido]['descripcion'];
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Los planetas</title>
</head>
<body>

    <h1>Planetas</h1>

    <?php if ($esValido): ?>

        <h2><?php echo htmlspecialchars($nombre); ?></h2>

        <p><?php echo htmlspecialchars($descripcion); ?></p>

    <?php else: ?>

        <p>Indique un número válido de planeta (0 al 7)
           para conocer su descripción.</p>

    <?php endif; ?>

</body>
</html>
