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

//  Función para limpiar strings
function limpiar_cadena($valor) {
    return trim(filter_var($valor, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH));
}

// Recuperar y sanitizar datos del formulario
$id_Postulacion     = filter_input(INPUT_POST, 'id_Postulacion', FILTER_VALIDATE_INT);
$nombre             = limpiar_cadena($_POST['nombre'] ?? '');
$tipo_id            = limpiar_cadena($_POST['tipo_id'] ?? '');
$numero_id          = limpiar_cadena($_POST['numero_id'] ?? '');
$fecha_nac          = limpiar_cadena($_POST['fecha_nac'] ?? '');
$lugar_nac          = limpiar_cadena($_POST['lugar_nac'] ?? '');
$genero             = limpiar_cadena($_POST['genero'] ?? '');
$nacionalidad       = limpiar_cadena($_POST['nacionalidad'] ?? '');
$direccion          = limpiar_cadena($_POST['direccion'] ?? '');
$ciudad             = limpiar_cadena($_POST['ciudad'] ?? '');
$departamento       = limpiar_cadena($_POST['departamento'] ?? '');
$correo             = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$telefono           = limpiar_cadena($_POST['telefono'] ?? '');
$nombre_emergencia  = limpiar_cadena($_POST['nombre_emergencia'] ?? '');
$parentesco         = limpiar_cadena($_POST['parentesco'] ?? '');
$telefono_emergencia= limpiar_cadena($_POST['telefono_emergencia'] ?? '');
$convocatoria       = limpiar_cadena($_POST['convocatoria'] ?? '');
$programa           = limpiar_cadena($_POST['programa'] ?? '');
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

//  Verificar campos obligatorios
if (
    !$id_Postulacion || empty($nombre) || empty($tipo_id) || empty($numero_id) ||
    empty($fecha_nac) || empty($lugar_nac) || empty($genero) || empty($nacionalidad) ||
    empty($direccion) || empty($ciudad) || empty($departamento) || !$correo ||
    empty($telefono) || empty($nombre_emergencia) || empty($parentesco) || empty($telefono_emergencia) ||
    empty($convocatoria) || empty($programa)
) {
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
    $resultado = $modelo->editar_postulacion(
        $id_Postulacion,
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

    if ($resultado) {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => 'Actualización exitosa',
            'mensaje' => 'La postulación ha sido actualizada correctamente.'
        ];
    } else {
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

//  Redirigir de vuelta
header("Location: ../../../Views/Page/Admin/postulaciones.php");
exit();
