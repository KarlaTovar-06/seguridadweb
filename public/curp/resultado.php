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
        <li><strong>CURP:</strong> <?php echo htmlspecialchars($curp); ?></li>
        <li><strong>RFC:</strong> <?php echo htmlspecialchars($rfc); ?></li>
        
    </ul>

    <p><a href="formulario.php">Volver al formulario</a></p>
</body>
</html>