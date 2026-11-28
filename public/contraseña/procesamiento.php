<?php

$contrasena = trim($_POST['contrasena'] ?? '');
$validar    = trim($_POST['validar'] ?? '');

$errores = [];

if ($contrasena === '') {
    $errores[] = "La contraseña es obligatoria";
} else {
    if (strlen($contrasena) < 8 || strlen($contrasena) > 24) {
        $errores[] = "La contraseña debe tener de 8 a 24 caracteres";
    }
    if (preg_match('/\s/', $contrasena) === 1) {
        $errores[] = "La contraseña no debe tener espacios";
    }
    if (preg_match('/[a-z]/', $contrasena) !== 1) {
        $errores[] = "La contraseña debe tener al menos una minúscula";
    }
    if (preg_match('/[A-Z]/', $contrasena) !== 1) {
        $errores[] = "La contraseña debe tener al menos una mayúscula";
    }
    if (preg_match('/\d/', $contrasena) !== 1) {
        $errores[] = "La contraseña debe tener al menos un número";
    }
    if (preg_match('/[^A-Za-z0-9\s]/', $contrasena) !== 1) {
        $errores[] = "La contraseña debe tener al menos un carácter especial";
    }
    if ($contrasena !== $validar) {
        $errores[] = "Las contraseñas no coinciden";
    }
}

if (!empty($errores)) {
    require 'formulario.php';
} else {
    require 'resultado.php';
}