<?php
session_start();

include_once '../../../Models/Admin/models-usuarios.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    include_once "../../../Models/Admin/usuarios.php";
    $usuario = new crear_usuario();

    $id = $_POST["id"];

    try {
        $resultado = $usuario->eliminarUsuario($id);

        if ($resultado === true) {
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => 'Usuario eliminado',
                'mensaje' => 'El usuario ha sido eliminado correctamente.'
            ];
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error al eliminar',
                'mensaje' => 'No se pudo eliminar el usuario. Intente de nuevo.'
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