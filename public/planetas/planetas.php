<?php
header('Content-Type: text/html; charset=utf-8');

// Arreglo asociativo con los 8 planetas del sistema solar
$planetas = [
    [
        "nombre" => "Mercurio",
        "descripcion" => "El planeta más cercano al Sol y el más pequeño del sistema solar. No tiene atmósfera significativa y sus temperaturas varían enormemente entre el día y la noche."
    ],
    [
        "nombre" => "Venus",
        "descripcion" => "El planeta más caliente del sistema solar por su densa atmósfera de dióxido de carbono. Tiene una rotación retrógrada y es muy similar a la Tierra en tamaño."
    ],
    [
        "nombre" => "Tierra",
        "descripcion" => "El único planeta conocido que alberga vida. Tiene agua líquida en su superficie y una atmósfera rica en nitrógeno y oxígeno."
    ],
    [
        "nombre" => "Marte",
        "descripcion" => "Conocido como el planeta rojo por el óxido de hierro en su superficie. Tiene dos pequeñas lunas, Fobos y Deimos, y el volcán más grande del sistema solar, el Monte Olimpo."
    ],
    [
        "nombre" => "Júpiter",
        "descripcion" => "El planeta más grande del sistema solar, un gigante gaseoso con la famosa Gran Mancha Roja, una tormenta que lleva siglos activa."
    ],
    [
        "nombre" => "Saturno",
        "descripcion" => "Famoso por su espectacular sistema de anillos formado por hielo y roca. Es un gigante gaseoso con una densidad menor que la del agua."
    ],
    [
        "nombre" => "Urano",
        "descripcion" => "Un gigante helado que gira prácticamente de lado, con una inclinación axial de cerca de 98 grados. Su color azul verdoso se debe al metano en su atmósfera."
    ],
    [
        "nombre" => "Neptuno",
        "descripcion" => "El planeta más lejano del Sol, un gigante helado de color azul intenso con los vientos más veloces del sistema solar."
    ],
];

// Recibir el índice por GET: planetas.php?indice=2
$planetaElegido = $_GET['planeta'] ?? null;

if (!is_null($planetaElegido) && is_string($planetaElegido) && array_key_exists($planetaElegido, $planetas)) {
    $nombre = $planetas[$planetaElegido]['nombre'];
    $descripcion = $planetas[$planetaElegido]['descripcion'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>
    <?php if (isset($nombre)): ?>
        <h2><?php echo htmlspecialchars($nombre); ?></h2>
        <p><?php echo htmlspecialchars($descripcion); ?></p>
    <?php else: ?>
        <p>Indique un número válido de planeta (0 al 7) para conocer su descripción.</p>
    <?php endif; ?>
</body>
</html>