<?php
session_start();

include_once "../../../Models/Postulaciones/models-Postulaciones.php";

// Asegurarse que el método es POST y que se ha enviado un ID
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_Usuario"])) {
    $usuario = new crear_postulaciones();

    $id = $_POST["id_Usuario"]; // Asegurarse de que el nombre del campo coincide con el formulario
    $accion = $_POST["accion"]; // aceptar o rechazar

    try {
        $nuevoEstado = $accion === 'aceptar' ? 'A' : 'R';
        $resultado = $usuario->cambiarEstadoPostulacion($id, $nuevoEstado); // Llamar al método correcto para cambiar el estado

        if ($resultado === true) { // Verificar si la actualización fue exitosa o no
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => $accion === 'aceptar' ? 'Postulación aceptada' : 'Postulación rechazada',
                'mensaje' => $accion === 'aceptar' 
                    ? 'La postulación ha sido aceptada correctamente.' 
                    : 'La postulación ha sido rechazada correctamente.'
            ];
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => $accion === 'aceptar' ? 'Error al aceptar' : 'Error al rechazar',
                'mensaje' => $accion === 'aceptar'
                    ? 'No se pudo aceptar la postulación. Intente de nuevo.'
                    : 'No se pudo rechazar la postulación. Intente de nuevo.'
            ];
        }
    } catch (Exception $e) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Excepción capturada',
            'mensaje' => $e->getMessage()
        ];
    }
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
?>