<?php
// Iniciar sesión al principio del archivo
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

$modelo = new Programa_curricular();
$programas = $modelo->consul_General_Programa_Curric(); // Trae todos los programas activos

// Mostrar mensajes de éxito/error
if (isset($_SESSION['success'])) {
    $mensajeExito = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $mensajeError = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Depuración: Verificar qué datos se están obteniendo
// echo "<pre>";
// var_dump($programas);
// echo "</pre>";
?>
