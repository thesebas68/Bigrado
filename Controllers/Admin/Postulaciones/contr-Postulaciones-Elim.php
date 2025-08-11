<?php
session_start();

require_once "../../../Models/Postulaciones/models-Postulaciones.php";

// Asegurarse que el método es POST y que se ha enviado un ID
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_Usuario"])) {
    $usuario = new crear_postulaciones();

    $id = $_POST["id_Usuario"]; // Asegurarse de que el nombre del campo coincide con el formulario

    try {
        $resultado = $usuario->eliminar_postulacion($id); // Llamar al método correcto para eliminar la postulación

        if ($resultado === true) { // Verificar si la eliminación fue exitosa o no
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
}