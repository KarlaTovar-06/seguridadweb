<?php

$nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');

$correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);

$edad = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 18,
        'max_range' => 99,
    ],
]);

$errores = [];

if ($nombre === '') {
    $errores[] = "El nombre es obligatorio";
}
if ($correo === null || $correo === false) {
    $errores[] = "El correo no es válido";
}
if ($edad === null || $edad === false) {
    $errores[] = "La edad debe ser un número entre 18 y 99";
}

if (!empty($errores)) {
    require 'formulario.php';
} else {
    require 'resultado.php';
}