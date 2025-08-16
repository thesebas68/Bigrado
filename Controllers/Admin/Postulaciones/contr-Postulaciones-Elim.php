<?php
session_start();
require_once "../../../Models/Postulaciones/models-Postulaciones.php";

// Validar que la petición sea POST y que llegue el id
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_Usuario"])) {
    $usuario = new crear_postulaciones();

    $id = $_POST["id_Usuario"];

    try {
        $resultado = $usuario->eliminar_postulacion($id);

        if ($resultado === true) {
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => 'Postulación eliminada',
                'mensaje' => 'La postulación ha sido eliminada correctamente.'
            ];
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error al eliminar',
                'mensaje' => 'No se pudo eliminar la postulación. Intente de nuevo.'
            ];
        }
    } catch (Exception $e) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Excepción capturada',
            'mensaje' => $e->getMessage()
        ];
    }

    // Redirigir siempre de vuelta
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();

} else {
    $_SESSION['alerta'] = [
        'tipo' => 'warning',
        'titulo' => 'Solicitud no válida',
        'mensaje' => 'No se pudo procesar la solicitud.'
    ];
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}
