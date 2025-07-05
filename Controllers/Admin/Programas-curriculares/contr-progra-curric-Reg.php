<?php
ob_start();
session_start();

require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// 1. Validar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Método no permitido';
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// 2. Validar y sanitizar entradas
try {
    $nombrePrograma = filter_input(INPUT_POST, 'programaCurri', FILTER_SANITIZE_STRING);
    $nombreCoordPrograma = filter_input(INPUT_POST, 'coordinadorCurri', FILTER_SANITIZE_STRING);
    $telefonoCurri = filter_input(INPUT_POST, 'telefonoCurri', FILTER_SANITIZE_EMAIL);
    $correoCurri = filter_input(INPUT_POST, 'correoCurri', FILTER_SANITIZE_EMAIL);
    
    // Validaciones
    if (empty($nombrePrograma) || empty($nombreCoordPrograma) || empty($telefonoCurri) || empty($correoCurri)) {
        throw new Exception('Todos los campos son obligatorios');
    }

    // 4. Registrar usuario
    $registro = new Programa_curricular();
    $resultado = $registro->insert_Programa_Curric($nombrePrograma, $nombreCoordPrograma, $telefonoCurri, $correoCurri);

    // 5. Manejar respuesta (versión mejorada)
    if ($resultado === true) {
        // Registro exitoso pero sin datos de usuario (ajusta según tu modelo)
        $_SESSION['registro_exitoso'] = true;
        header("Location:../../../Views/Page/Admin/programas-curriculares.php");
        // header("Location: https://google.com");
        exit();
    }
    else {
        // Registro fallido
        throw new Exception('No se pudo completar el registro');
    }

} catch (Exception $e) {
    error_log('Error en registro: ' . $e->getMessage());
    $_SESSION['error'] = $e->getMessage();
        header("Location:../../../Views/Page/Admin/programas-curriculares.php");
        // header("Location: https://developer.mozilla.org/es/docs/Web/HTTP/Reference/Status/302");
    exit();
}

ob_end_flush();
?>