<?php
// Iniciar sesión para manejar mensajes tipo alerta
session_start();

// Incluir el modelo que contiene la lógica de postulaciones
include_once "../../../Models/Postulaciones/models-Postulaciones.php";

// Validar que el request venga por POST y que llegue un id_Usuario
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_Usuario"], $_POST["accion"])) {
    
    // Instancia del modelo
    $usuario = new crear_postulaciones();

    // Recibir datos del formulario
    $id = $_POST["id_Usuario"];      // ID del usuario postulante
    $accion = $_POST["accion"];      // Puede ser 'aceptar' o 'rechazar'

    try {
        // Definir nuevo estado según la acción
        $nuevoEstado = $accion === "aceptar" ? "A" : "R";

        // Llamar al método del modelo para cambiar el estado
        $resultado = $usuario->cambiarEstadoPostulacion($id, $nuevoEstado);

        // Validar si el cambio fue exitoso
        if ($resultado === true) {
            $_SESSION["alerta"] = [
                "tipo" => "success",
                "titulo" => $accion === "aceptar" ? "Postulación aceptada" : "Postulación rechazada",
                "mensaje" => $accion === "aceptar" 
                    ? "La postulación ha sido aceptada correctamente." 
                    : "La postulación ha sido rechazada correctamente."
            ];
        } else {
            $_SESSION["alerta"] = [
                "tipo" => "error",
                "titulo" => $accion === "aceptar" ? "Error al aceptar" : "Error al rechazar",
                "mensaje" => $accion === "aceptar"
                    ? "No se pudo aceptar la postulación. Intente de nuevo." 
                    : "No se pudo rechazar la postulación. Intente de nuevo."
            ];
        }

    } catch (Exception $e) {
        // Manejo de excepción
        $_SESSION["alerta"] = [
            "tipo" => "error",
            "titulo" => "Excepción capturada",
            "mensaje" => $e->getMessage()
        ];
    }

    // Redirigir siempre de vuelta a la vista de postulaciones
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();

} else {
    // Cuando no llegan datos válidos
    $_SESSION["alerta"] = [
        "tipo" => "warning",
        "titulo" => "Solicitud no válida",
        "mensaje" => "No se pudo procesar la solicitud."
    ];
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}
