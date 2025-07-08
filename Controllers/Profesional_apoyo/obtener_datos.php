<?php
include_once '../../Models/Profesional/profesional.php';

$usuario = new crear_usuario();
$usuarios = $usuario->obtenerTodosLosUsuarios();

header('Content-Type: application/json');
echo json_encode($usuarios);
?>
