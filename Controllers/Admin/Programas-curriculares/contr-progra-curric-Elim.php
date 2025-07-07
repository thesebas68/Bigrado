<?php
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Método no permitido";
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$usuario_actualizacion = isset($_SESSION['correo_usuario']) ? $_SESSION['correo_usuario'] : 'sistema@autogenerado';

if (!$id) {
    $_SESSION['error'] = "ID inválido";
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

$model = new Programa_curricular();
$resultado = $model->elim_Programa_Curric($id, $usuario_actualizacion);

if ($resultado === true) {
    $_SESSION['success'] = "Programa curricular eliminado con éxito.";
} else {
    $_SESSION['error'] = "No se pudo eliminar el programa curricular. Detalle: " . $resultado->getMessage();
}

header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
exit();
?>