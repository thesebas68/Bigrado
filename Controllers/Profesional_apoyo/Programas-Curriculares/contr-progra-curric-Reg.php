<?php
ob_start();
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

$_SESSION['Correo_Electronico'] = $datosUsuario['Correo_Electronico'];
$_SESSION['Nombre_Rol'] = $datosUsuario['Nombre_Rol'];
// 1. Validar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Método no permitido';
    header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
    exit();
}

try {
    // 2. Validar y sanitizar entradas
    $nombrePrograma = filter_input(INPUT_POST, 'programaCurri', FILTER_SANITIZE_STRING);
    $sedePrograma = filter_input(INPUT_POST, 'sedeCurri', FILTER_SANITIZE_STRING);
    $facultadPrograma = filter_input(INPUT_POST, 'facultadCurri', FILTER_SANITIZE_STRING);
    $nombreCoordPrograma = filter_input(INPUT_POST, 'coordinadorCurri', FILTER_SANITIZE_STRING);
    $telefonoCurri = filter_input(INPUT_POST, 'telefonoCurri', FILTER_SANITIZE_STRING);
    $correoCurri = filter_input(INPUT_POST, 'correoCurri', FILTER_VALIDATE_EMAIL);
    $nivelformacion = filter_input(INPUT_POST, 'nivelformacion', FILTER_SANITIZE_STRING);
    
    
    // Usuario que hace el registro (desde sesión idealmente)
    $usuario_creacion = isset($_SESSION['correo_usuario']) ? $_SESSION['correo_usuario'] : 'sistema@autogenerado';

    // 3. Validaciones adicionales
    if (!$correoCurri) {
        throw new Exception('El correo electrónico no es válido');
    }

    if (empty($nombrePrograma) || empty($sedePrograma) || empty($facultadPrograma) || empty($nombreCoordPrograma) || empty($telefonoCurri)|| empty($correoCurri)|| empty($nivelformacion) || empty($usuario_creacion)
    
    ) {
        throw new Exception('Todos los campos son obligatorios');
    }

    // 4. Registrar programa curricular
    $registro = new Programa_curricular();
    $resultado = $registro->insert_Programa_Curric(
    $nombrePrograma, $sedePrograma, $facultadPrograma, 
    $nombreCoordPrograma, $telefonoCurri, $correoCurri, 
    $nivelformacion, $usuario_creacion
);


    // 5. Manejar respuesta
    if ($resultado === true) {
        $_SESSION['registro_exitoso'] = true;
        header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
        exit();
    } else {
        throw new Exception('No se pudo completar el registro');
    }

} catch (Exception $e) {
    // 6. Manejo de errores
    error_log('Error en registro: ' . $e->getMessage());
    $_SESSION['error'] = $e->getMessage();
    header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
    exit();
}

ob_end_flush();
?>
