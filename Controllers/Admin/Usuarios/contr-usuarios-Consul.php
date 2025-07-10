<?php

session_start();

include_once '../../../Models/Admin/models-usuarios.php';

// consultar datos del usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $usuario = new crear_usuario();
    $respuesta = $usuario->ObtenerDatosUsuario($id);
    echo json_encode($respuesta);
}


?>