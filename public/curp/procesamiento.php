<?php

$curp = trim($_POST['curp'] ?? '');
$rfc  = trim($_POST['rfc'] ?? '');

$regexCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM]'
           . '(AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)'
           . '[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/i';

$regexRFC = '/^[A-ZÑ&]{3,4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])([A-Z\d]{2}[A\d])?$/iu';

$errores = [];

if (preg_match($regexCURP, $curp) !== 1) {
    $errores[] = "La CURP no es válida";
}
if (preg_match($regexRFC, $rfc) !== 1) {
    $errores[] = "El RFC no es válido";
}

if (!empty($errores)) {
    require 'formulario.php';
} else {
    require 'resultado.php';
}