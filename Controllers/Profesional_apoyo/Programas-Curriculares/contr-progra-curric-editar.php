<?php
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// 1. Verificar que el método sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Método no permitido";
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

// 3. Obtener el usuario que hace la actualización desde la sesión
$usuario_actualizacion = isset($_SESSION['correo_usuario']) ? $_SESSION['correo_usuario'] : 'sistema@autogenerado';

// 4. Validar campos obligatorios
if (
    !$id || empty($programa) || empty($sede) || empty($facultad) ||
    empty($coordinador) || empty($telefono) || !$correo || empty($nivel_formacion)
) {
    $_SESSION['error'] = "Todos los campos son obligatorios y deben ser válidos.";
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// 5. Actualizar el programa curricular
$model = new Programa_curricular();
$resultado = $model->actua_Programa_Curric(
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

// 6. Manejar el resultado
if ($resultado === true) {
    $_SESSION['success'] = "Programa curricular actualizado con éxito.";
} else {
    $_SESSION['error'] = "No se pudo actualizar el programa curricular. Detalle: " . $resultado->getMessage();
}

header("Location:../../../Views/Page/Profesional/programas_curriculares_profesional.php");
exit();
?>