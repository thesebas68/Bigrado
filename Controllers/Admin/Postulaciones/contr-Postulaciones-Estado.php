<?php
// Iniciar sesión para manejar mensajes tipo alerta
session_start();

// Incluir el modelo que contiene la lógica de postulaciones
include_once "../../../Models/Postulaciones/models-Postulaciones.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_Usuario"], $_POST["accion"])) {
    
    // Instancia del modelo
    $inscripcion = new crear_postulaciones();

    // Recibir datos del formulario
    $id = $_POST["id_Usuario"];                 // id de la inscripción
    $accion = $_POST["accion"];         // 'aprobar' o 'rechazar'
    $observaciones = $_POST["observaciones"] ?? '';  // Comentario del admin

    try {
        // Definir nuevo estado según la acción
        $nuevoEstado = $accion === "aprobar" ? "Aprobada" : "Rechazada";

        // Llamar al método del modelo
        $resultado = $inscripcion->cambiarEstadoPostulacion($id, $nuevoEstado, $observaciones);

        if ($resultado === true) {
            $_SESSION["alerta"] = [
                "tipo" => "success",
                "titulo" => $accion === "aprobar" ? "Postulación aprobada" : "Postulación rechazada",
                "mensaje" => "Se actualizó la inscripción correctamente."
            ];
        } else {
            $_SESSION["alerta"] = [
                "tipo" => "error",
                "titulo" => "Error",
                "mensaje" => "No se pudo actualizar la inscripción. Intente de nuevo."
            ];
        }

    } catch (Exception $e) {
        $_SESSION["alerta"] = [
            "tipo" => "error",
            "titulo" => "Excepción capturada",
            "mensaje" => $e->getMessage()
        ];
    }

    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}