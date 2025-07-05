<?php
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// Verificar que sea una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("HTTP/1.1 405 Method Not Allowed");
    exit;
}

try {
    // Obtener ID del programa a eliminar
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);

    if (empty($id)) {
        throw new Exception("ID del programa no especificado");
    }

    // Crear instancia del modelo y ejecutar eliminación
    $programaModel = new Programa_curricular();
    $resultado = $programaModel->elim_Programa_Curric($id);

    if ($resultado instanceof Exception) {
        throw $resultado;
    }

    // Redirigir con mensaje de éxito
    $_SESSION['success'] = "Programa eliminado exitosamente";
    header("Location: listar_programas.php");
    exit();

} catch (Exception $e) {
    // Manejo de errores
    $_SESSION['error'] = "Error al eliminar programa: " . $e->getMessage();
    header("Location: listar_programas.php");
    exit();
}
?>