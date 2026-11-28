<?php
// Si se abre directo, $errores todavía no existe
$errores = $errores ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario para crear contraseña</title>
</head>
<body>
    <h1>Formulario para crear contraseña</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="procesamiento.php" method="post">
        <p>
            <label for="contrasena">Crea tu contraseña:</label>
            <input type="password" id="contrasena" name="contrasena">
        </p>
        <p>
            <label for="validar">Confirma tu contraseña:</label>
            <input type="password" id="validar" name="validar">
        </p>
        <p>
            <button type="submit">Enviar</button>
        </p>
    </form>

    <section>
        <p>Ayuda: La contraseña debe de tener</p>
        <ul>
            <li>Al menos una letra minuscula
            </li>
            <li>Al menos una letra minuscula</li>
            <li>Al menos un numero</li>
            <li>Al menos un caracte especial</li>
            <li>No puede tener espacios en balnco y saltos de lines</li>
            <li>Una longitud de 8 a 24 caracteres</li>
        </ul>

    </section>
</body>
</html>