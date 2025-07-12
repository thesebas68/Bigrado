<?php
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// 1. Verificar método
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Método no permitido',
        'mensaje' => 'Acción no válida. Solo se permite mediante formulario.'
    ];
    header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
    exit();
}

// 2. Recuperar y sanitizar datos del formulario
$id                 = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$programa           = filter_input(INPUT_POST, 'programa', FILTER_SANITIZE_STRING);
$sede               = filter_input(INPUT_POST, 'sede', FILTER_SANITIZE_STRING);
$facultad           = filter_input(INPUT_POST, 'facultad', FILTER_SANITIZE_STRING);
$coordinador        = filter_input(INPUT_POST, 'coordinador', FILTER_SANITIZE_STRING);
$telefono           = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
$correo             = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$nivel_formacion    = filter_input(INPUT_POST, 'nivelformacion', FILTER_SANITIZE_STRING);

$usuario_actualizacion = $_SESSION['correo_usuario'] ?? 'sistema@autogenerado';

// 3. Validación
if (
    !$id || empty($programa) || empty($sede) || empty($facultad) ||
    empty($coordinador) || empty($telefono) || !$correo || empty($nivel_formacion)
) {
    $_SESSION['alerta'] = [
        'tipo' => 'warning',
        'titulo' => 'Campos incompletos',
        'mensaje' => 'Todos los campos son obligatorios y deben ser válidos.'
    ];
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// 4. Intentar actualizar
try {
    $modelo = new Programa_Curricular();
    $resultado = $modelo->actua_Programa_Curric(
        $id,
        $programa,
        $sede,
        $facultad,
        $coordinador,
        $telefono,
        $correo,
        $nivel_formacion,
        $usuario_actualizacion
    );

    if ($resultado === true) {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => '¡Actualizado!',
            'mensaje' => 'El programa curricular se actualizó correctamente.'
        ];
    } else {
        throw new Exception("Error desconocido al actualizar.");
    }

} catch (Exception $e) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Error al actualizar',
        'mensaje' => $e->getMessage()
    ];
}

// 5. Redirección
header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
exit();
