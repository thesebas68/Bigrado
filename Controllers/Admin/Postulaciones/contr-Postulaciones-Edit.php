<?php
session_start();
require_once "../../../Models/Postulaciones/models-Postulaciones.php";

// Validar que sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['alerta'] = [
        'tipo'   => 'error',
        'titulo' => 'Método no permitido',
        'mensaje'=> 'Acción no válida. Solo se permite mediante formulario.'
    ];
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}

// Recuperar y sanitizar datos
$id_Usuario               = filter_input(INPUT_POST, 'id_Usuario', FILTER_VALIDATE_INT);
$nombre                   = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
$tipo_id                  = filter_input(INPUT_POST, 'tipo_id', FILTER_SANITIZE_STRING);
$numero_id                = filter_input(INPUT_POST, 'numero_id', FILTER_SANITIZE_STRING);
$fecha_nac                = filter_input(INPUT_POST, 'fecha_nac', FILTER_SANITIZE_STRING);
$lugar_nac                = filter_input(INPUT_POST, 'lugar_nac', FILTER_SANITIZE_STRING);
$genero                   = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_STRING);
$nacionalidad             = filter_input(INPUT_POST, 'nacionalidad', FILTER_SANITIZE_STRING);
$direccion                = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_STRING);
$ciudad                   = filter_input(INPUT_POST, 'ciudad', FILTER_SANITIZE_STRING);
$departamento             = filter_input(INPUT_POST, 'departamento', FILTER_SANITIZE_STRING);
$correo                   = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$telefono                 = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
$nombre_emergencia        = filter_input(INPUT_POST, 'nombre_emergencia', FILTER_SANITIZE_STRING);
$parentesco               = filter_input(INPUT_POST, 'parentesco', FILTER_SANITIZE_STRING);
$telefono_emergencia      = filter_input(INPUT_POST, 'telefono_emergencia', FILTER_SANITIZE_STRING);
$id_Universidad_Convenio  = filter_input(INPUT_POST, 'id_Universidad_Convenio', FILTER_VALIDATE_INT);
$id_Programa_Curricular   = filter_input(INPUT_POST, 'id_Programa_Curricular', FILTER_VALIDATE_INT);

$usuario_actualizacion    = $_SESSION['correo_usuario'] ?? 'sistema@autogenerado';

// 👉 Solo validamos los campos OBLIGATORIOS para actualizar
if (!$id_Usuario || !$id_Universidad_Convenio || !$id_Programa_Curricular) {
    $_SESSION['alerta'] = [
        'tipo'   => 'warning',
        'titulo' => 'Campos obligatorios',
        'mensaje'=> 'Debes seleccionar estudiante, convocatoria y programa curricular.'
    ];
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}

// (Opcional) manejo de archivos
/*
$documentos_postulacion = null;
if (!empty($_FILES['documentos_postulacion']['name'])) {
    // lógica de guardado...
}
*/

try {
    $modelo = new crear_postulaciones();

    $resultado = $modelo->actualizar_postulacion(
        $id_Usuario,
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
        $id_Programa_Curricular,
        $usuario_actualizacion
    );

    if ($resultado) {
        $_SESSION['alerta'] = [
            'tipo'   => 'success',
            'titulo' => 'Actualización exitosa',
            'mensaje'=> 'La postulación ha sido actualizada correctamente.'
        ];
    } else {
        $_SESSION['alerta'] = [
            'tipo'   => 'error',
            'titulo' => 'Error al actualizar',
            'mensaje'=> 'No se pudo actualizar la postulación. Por favor, intenta nuevamente.'
        ];
    }
} catch (Exception $e) {
    $_SESSION['alerta'] = [
        'tipo'   => 'error',
        'titulo' => 'Error inesperado',
        'mensaje'=> 'Ocurrió un error al actualizar la postulación.'
    ];
}

header("Location: ../../../Views/Page/Admin/postulaciones.php");
exit();
?>