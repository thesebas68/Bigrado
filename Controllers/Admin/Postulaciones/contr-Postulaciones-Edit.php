<?php
// Inicia la sesión para manejar mensajes y datos entre peticiones
session_start();
// Importa el modelo de Programa Curricular para acceder a sus métodos
require_once "../../../Models/Postulaciones/models-Postulaciones.php";

//  Validar que la solicitud sea por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Método no permitido',
        'mensaje' => 'Acción no válida. Solo se permite mediante formulario.'
    ];
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}

// Recuperar y sanitizar datos del formulario
$id_Usuario         = filter_input(INPUT_POST, 'id_Usuario', FILTER_VALIDATE_INT);
$nombre             = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
$tipo_id            = filter_input(INPUT_POST, 'tipo_id', FILTER_SANITIZE_STRING);
$numero_id          = filter_input(INPUT_POST, 'numero_id', FILTER_SANITIZE_STRING);
$fecha_nac          = filter_input(INPUT_POST, 'fecha_nac', FILTER_SANITIZE_STRING);
$lugar_nac          = filter_input(INPUT_POST, 'lugar_nac', FILTER_SANITIZE_STRING);
$genero             = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_STRING);
$nacionalidad       = filter_input(INPUT_POST, 'nacionalidad', FILTER_SANITIZE_STRING);
$direccion          = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_STRING);
$ciudad             = filter_input(INPUT_POST, 'ciudad', FILTER_SANITIZE_STRING);
$departamento       = filter_input(INPUT_POST, 'departamento', FILTER_SANITIZE_STRING);
$correo             = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$telefono           = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
$nombre_emergencia  = filter_input(INPUT_POST, 'nombre_emergencia', FILTER_SANITIZE_STRING);
$parentesco         = filter_input(INPUT_POST, 'parentesco', FILTER_SANITIZE_STRING);
$telefono_emergencia= filter_input(INPUT_POST, 'telefono_emergencia', FILTER_SANITIZE_STRING);
$convocatoria       = filter_input(INPUT_POST, 'convocatoria', FILTER_SANITIZE_STRING);
$programa           = filter_input(INPUT_POST, 'programa', FILTER_SANITIZE_STRING);

// Recupera el usuario que realiza la actualización desde la sesión, o usa uno genérico si no está definido

$usuario_actualizacion = $_SESSION['correo_usuario'] ?? 'sistema@autogenerado';

//  Validar archivo (si se envió)
$documentos_postulacion = null;
if (!empty($_FILES['documentos_postulacion']['name'])) {
    $archivoTmp  = $_FILES['documentos_postulacion']['tmp_name'];
    $nombreArchivo = basename($_FILES['documentos_postulacion']['name']);
    $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
    $permitidos = ['pdf', 'doc', 'docx', 'jpg', 'png'];

    if (in_array($extension, $permitidos)) {
        $rutaDestino = "../../../Uploads/Postulaciones/" . time() . "_" . $nombreArchivo;
        if (move_uploaded_file($archivoTmp, $rutaDestino)) {
            $documentos_postulacion = $rutaDestino;
        }
    }
}

// Validar que todos los campos requeridos estén presentes y sean válidos
if (
    !$id_Usuario || empty($nombre) || empty($tipo_id) || empty($numero_id) ||
    empty($fecha_nac) || empty($lugar_nac) || empty($genero) || empty($nacionalidad) ||
    empty($direccion) || empty($ciudad) || empty($departamento) || !$correo ||
    empty($telefono) || empty($nombre_emergencia) || empty($parentesco) || empty($telefono_emergencia) ||
    empty($convocatoria) || empty($programa)
) {
        // Si algún dato falta o es inválido, se guarda una alerta en sesión y se redirige

    $_SESSION['alerta'] = [
        'tipo' => 'warning',
        'titulo' => 'Campos incompletos',
        'mensaje' => 'Todos los campos son obligatorios y deben ser válidos.'
    ];
    header("Location: ../../../Views/Page/Admin/postulaciones.php");
    exit();
}

try {
    //  Crear instancia del modelo
    $modelo = new crear_postulaciones();

    //  Llamar método para editar la postulación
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
        $convocatoria,
        $programa,
        $documentos_postulacion,
        $usuario_actualizacion
    );
    // Verificar si la actualización fue exitosa

    if ($resultado) {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => 'Actualización exitosa',
            'mensaje' => 'La postulación ha sido actualizada correctamente.'
        ];
    } else {
    // Si no fue exitoso, lanzar una excepción genérica
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Error al actualizar',
            'mensaje' => 'No se pudo actualizar la postulación. Por favor, intenta nuevamente.'
        ];
    }
} catch (Exception $e) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Error al actualizar',
        'mensaje' => 'No se pudo actualizar la postulación. Por favor, intenta nuevamente.'
    ];
}

// Redirige al usuario de vuelta a la página
header("Location: ../../../Views/Page/Admin/postulaciones.php");
// Finaliza el script para evitar ejecución adicional

exit();
