<?php
ob_start();
session_start();
require_once "../../../Models/Postulaciones/models-postulaciones.php";

// Verifica que el método sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Método no permitido',
        'mensaje' => 'No se permite el acceso directo a este recurso.'
    ];
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}

try {
    // Sanitizar entradas del formulario - NOMBRES CORREGIDOS
    $nombre            = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $tipo_id           = filter_input(INPUT_POST, 'tipo_id', FILTER_SANITIZE_STRING);
    $numero_id         = filter_input(INPUT_POST, 'numero_id', FILTER_SANITIZE_STRING);
    $fecha_nac         = filter_input(INPUT_POST, 'fecha_nac', FILTER_SANITIZE_STRING);
    $lugar_nac         = filter_input(INPUT_POST, 'lugar_nac', FILTER_SANITIZE_STRING);
    $genero            = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_STRING); // CORREGIDO
    $nacionalidad      = filter_input(INPUT_POST, 'nacionalidad', FILTER_SANITIZE_STRING);
    $direccion         = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_STRING);
    $ciudad            = filter_input(INPUT_POST, 'ciudad', FILTER_SANITIZE_STRING);
    $departamento      = filter_input(INPUT_POST, 'departamento', FILTER_SANITIZE_STRING);
    $correo            = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
    $telefono          = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
    $nombre_emergencia = filter_input(INPUT_POST, 'nombre_emergencia', FILTER_SANITIZE_STRING);
    $parentesco        = filter_input(INPUT_POST, 'parentesco', FILTER_SANITIZE_STRING);
    $telefono_emergencia = filter_input(INPUT_POST, 'telefono_emergencia', FILTER_SANITIZE_STRING);
    $id_Universidad_Convenio  = filter_input(INPUT_POST, 'id_Universidad_Convenio', FILTER_SANITIZE_STRING);
    $id_Programa_Curricular = filter_input(INPUT_POST, 'id_Programa_Curricular', FILTER_SANITIZE_STRING);

    // Validar que el correo sea válido
    if (!$correo) {
        throw new Exception('El correo electrónico no es válido.');
    }

    // Validar que todos los campos requeridos estén completos
    if (
        empty($nombre) || empty($tipo_id) || empty($numero_id) || empty($fecha_nac) ||
        empty($lugar_nac) || empty($genero) || empty($nacionalidad) || empty($direccion) ||
        empty($ciudad) || empty($departamento) || empty($correo) || empty($telefono) ||
        empty($id_Universidad_Convenio) || empty($id_Programa_Curricular)
    ) {
        throw new Exception('Todos los campos obligatorios deben estar completos.');
    }

    // Los campos de emergencia son opcionales, pero si se proporciona uno, todos son requeridos
    if (!empty($nombre_emergencia) || !empty($parentesco) || !empty($telefono_emergencia)) {
        if (empty($nombre_emergencia) || empty($parentesco) || empty($telefono_emergencia)) {
            throw new Exception('Si proporciona información de emergencia, todos los campos son obligatorios.');
        }
    }

    // Ejecutar registro en el modelo
    $registro = new crear_postulaciones();
    $resultado = $registro->registrar(
        $nombre,
        $tipo_id,
        $numero_id,
        $fecha_nac,
        $lugar_nac,
        $genero,
        $nacionalidad,
        $direccion,
        $ciudad,
        $departamento,
        $correo,
        $telefono,
        $nombre_emergencia,
        $parentesco,
        $telefono_emergencia,
        $id_Universidad_Convenio,
        $id_Programa_Curricular
    );

    // Evaluar resultado
    if ($resultado === true) {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => '¡Postulación registrada!',
            'mensaje' => 'La postulación fue registrada correctamente.'
        ];
    } else {
        throw new Exception('No se pudo registrar la postulación.');
    }

} catch (Exception $e) {
    // Captura de errores
    error_log('Error en registro de postulación: ' . $e->getMessage());
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => '¡Error!',
        'mensaje' => $e->getMessage()
    ];
}

// Redireccionar a la vista
header("Location: ../../../Views/Page/Admin/postulaciones.php");
exit();

ob_end_flush();
?>