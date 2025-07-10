<?php
session_start();

include_once '../../../Models/Admin/models-usuarios.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    include_once "../../../Models/Admin/admin.php";
    $usuario = new crear_usuario();

    $id = $_POST["id"];
    
    try {
        $resultado = $usuario->desactivarUsuario($id);

        if ($resultado === true) {
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => 'Usuario desactivado',
                'mensaje' => 'El usuario ha sido desactivado correctamente.'
            ];
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error al desactivar',
                'mensaje' => 'No se pudo desactivar el usuario. Intente de nuevo.'
            ];
        }
    } catch (Exception $e) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Excepción capturada',
            'mensaje' => $e->getMessage()
        ];
    }

    header("Location: ../../../Views/Page/Admin/inicio.php");
    exit();
} else {
    $_SESSION['alerta'] = [
        'tipo' => 'warning',
        'titulo' => 'Solicitud no válida',
        'mensaje' => 'No se pudo procesar la solicitud.'
    ];
    header("Location: ../../../Views/Page/Admin/inicio.php");
    exit();
}
?>