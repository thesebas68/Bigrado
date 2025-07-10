<?php
include_once '../../../Models/Admin/admin.php';

$usuario = new crear_usuario();
$usuarios = $usuario->obtenerTodosLosUsuarios();

header('Content-Type: application/json');
echo json_encode($usuarios);
?>
