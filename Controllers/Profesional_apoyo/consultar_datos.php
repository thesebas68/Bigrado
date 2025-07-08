<?php

include_once '../../Models/Profesional/profesional.php';

// consultar datos del usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $usuario = new crear_usuario();
    $respuesta = $usuario->ObtenerDatosUsuario($id);
    echo json_encode($respuesta);
}


?>