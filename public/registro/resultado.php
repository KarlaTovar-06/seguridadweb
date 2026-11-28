<?php
// Solo se incluye desde procesamiento.php cuando los datos son válidos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>¡Registro exitoso!</h1>

    <p> Los datos recibidos son válidos.</p>
    <ul>
        <li><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre); ?></li>
        <li><strong>Correo:</strong> <?php echo htmlspecialchars($correo); ?></li>
        <li><strong>Edad:</strong> <?php echo htmlspecialchars($edad); ?></li>
    </ul>

    <p><a href="formulario.php">Volver al formulario</a></p>
</body>
</html>