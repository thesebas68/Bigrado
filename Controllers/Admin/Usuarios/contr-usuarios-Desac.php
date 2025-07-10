<?php
session_start();

include_once '../../../Models/Admin/models-usuarios.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"]) && isset($_POST["accion"])) {
   
    $usuario = new crear_usuario();

    $id = $_POST["id"];
    $accion = $_POST["accion"]; // 'activar' o 'desactivar'
    
    try {
        $nuevoEstado = $accion === 'activar' ? 'A' : 'I';
        $resultado = $usuario->cambiarEstadoUsuario($id, $nuevoEstado);

        if ($resultado === true) {
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => $accion === 'activar' ? 'Usuario activado' : 'Usuario desactivado',
                'mensaje' => $accion === 'activar' 
                    ? 'El usuario ha sido activado correctamente.' 
                    : 'El usuario ha sido desactivado correctamente.'
            ];
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => $accion === 'activar' ? 'Error al activar' : 'Error al desactivar',
                'mensaje' => $accion === 'activar'
                    ? 'No se pudo activar el usuario. Intente de nuevo.'
                    : 'No se pudo desactivar el usuario. Intente de nuevo.'
            ];
        }
    } catch (Exception $e) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Excepción capturada',
            'mensaje' => $e->getMessage()
        ];
    }

    header("Location: ../../../Views/Page/Admin/usuarios.php");
    exit();
} else {
    $_SESSION['alerta'] = [
        'tipo' => 'warning',
        'titulo' => 'Solicitud no válida',
        'mensaje' => 'No se pudo procesar la solicitud.'
    ];
    header("Location: ../../../Views/Page/Admin/usuarios.php");
    exit();
}
?>