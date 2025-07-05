<?php
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// Verificar que sea una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("HTTP/1.1 405 Method Not Allowed");
    exit;
}

try {
    // Obtener y sanitizar datos del formulario
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $nombre = filter_input(INPUT_POST, 'Nom_Prog_Curri', FILTER_SANITIZE_STRING);
    $coordinador = filter_input(INPUT_POST, 'Nom_Coord_Curri', FILTER_SANITIZE_STRING);
    $telefono = filter_input(INPUT_POST, 'Tel_Coord_Curri', FILTER_SANITIZE_STRING);
    $correo = filter_input(INPUT_POST, 'Correo_Coord_Curri', FILTER_SANITIZE_EMAIL);

    // Validaciones
    if (empty($id)) {
        throw new Exception("ID del programa no especificado");
    }

    if (empty($nombre) || empty($coordinador) || empty($telefono) || empty($correo)) {
        throw new Exception("Todos los campos son obligatorios");
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("El correo electrónico no es válido");
    }

    // Crear instancia del modelo y ejecutar actualización
    $programaModel = new Programa_curricular();
    $resultado = $programaModel->actua_Programa_Curric($id, $nombre, $coordinador, $telefono, $correo);

    if ($resultado instanceof Exception) {
        throw $resultado;
    }

    // Redirigir con mensaje de éxito
    $_SESSION['success'] = "Programa actualizado exitosamente";
    header("Location: listar_programas.php");
    exit();

} catch (Exception $e) {
    // Manejo de errores
    $_SESSION['error'] = "Error al actualizar programa: " . $e->getMessage();
    header("Location: editar_programa_form.php?id=" . $id);
    exit();
}
?>