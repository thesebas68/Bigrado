<?php
ob_start();
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// Asegurarse que el método es POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Método no permitido',
        'mensaje' => 'No se permite el acceso directo a este recurso.'
    ];
    header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
    exit();
}

try {
    // Validar y sanitizar entradas del formulario
    $nombrePrograma     = filter_input(INPUT_POST, 'programaCurri', FILTER_SANITIZE_STRING);
    $sedePrograma       = filter_input(INPUT_POST, 'sedeCurri', FILTER_SANITIZE_STRING);
    $facultadPrograma   = filter_input(INPUT_POST, 'facultadCurri', FILTER_SANITIZE_STRING);
    $nombreCoordPrograma = filter_input(INPUT_POST, 'coordinadorCurri', FILTER_SANITIZE_STRING);
    $telefonoCurri      = filter_input(INPUT_POST, 'telefonoCurri', FILTER_SANITIZE_STRING);
    $correoCurri        = filter_input(INPUT_POST, 'correoCurri', FILTER_VALIDATE_EMAIL);
    $nivelformacion     = filter_input(INPUT_POST, 'nivelformacion', FILTER_SANITIZE_STRING);

    // Usuario que realiza el registro
    $usuario_creacion = isset($_SESSION['correo_usuario']) ? $_SESSION['correo_usuario'] : 'sistema@autogenerado';

    // Validaciones adicionales
    if (!$correoCurri) {
        throw new Exception('El correo electrónico no es válido.');
    }

    if (
        empty($nombrePrograma) || empty($sedePrograma) || empty($facultadPrograma) ||
        empty($nombreCoordPrograma) || empty($telefonoCurri) || empty($correoCurri) ||
        empty($nivelformacion) || empty($usuario_creacion)
    ) {
        throw new Exception('Todos los campos son obligatorios.');
    }

    // Ejecutar el registro en el modelo
    $registro = new Programa_curricular();
    $resultado = $registro->insert_Programa_Curric(
        $nombrePrograma,
        $sedePrograma,
        $facultadPrograma,
        $nombreCoordPrograma,
        $telefonoCurri,
        $correoCurri,
        $nivelformacion,
        $usuario_creacion
    );

    // Verificar resultado e indicar respuesta al usuario
    if ($resultado === true) {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => '¡Registro exitoso!',
            'mensaje' => 'El programa curricular fue registrado correctamente.'
        ];
    } else {
        throw new Exception('No se pudo completar el registro.');
    }

} catch (Exception $e) {
    // Captura de errores y alertas
    error_log('Error en registro de programa curricular: ' . $e->getMessage());
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => '¡Error!',
        'mensaje' => $e->getMessage()
    ];
}

// Redireccionar a la vista
header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
exit();

ob_end_flush();
