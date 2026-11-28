<?php
// Si se abre directo, $errores todavía no existe
$errores = $errores ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de registro CURP y RFC</title>
</head>
<body>
    <h1>Formulario de registro CURP y RFC</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="procesamiento.php" method="post">
        <p>
            <label for="curp">CURP:</label>
            <input type="text" id="curp" name="curp">
        </p>
        <p>
            <label for="rfc">RFC:</label>
            <input type="text" id="rfc" name="rfc">
        </p>
        <p>
            <button type="submit">Enviar</button>
        </p>
    </form>
</body>
</html>