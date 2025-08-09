<?php
session_start();

include_once '../../../Models/Postulaciones/models-postulaciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_POST['id_Usuario'] ?? null;
    $usuario = new crear_postulaciones();
    
    // Si quieres todas
    if (empty($id_usuario)) {
        $respuesta = $usuario->mostrar_postulaciones();
    } else {
        // Si quieres filtrar por usuario
        $respuesta = $usuario->mostrar_postulaciones_por_usuario($id_usuario);
    }

    echo json_encode($respuesta);
}
