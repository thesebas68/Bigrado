<?php
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Método no permitido";
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

$id = $_POST['id'] ?? null;
$programa = $_POST['programa'] ?? null;
$coordinador = $_POST['coordinador'] ?? null;
$telefono = $_POST['telefono'] ?? null;
$correo = $_POST['correo'] ?? null;

if (!$id || !$programa || !$coordinador || !$telefono || !$correo) {
    $_SESSION['error'] = "Todos los campos son obligatorios";
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

$model = new Programa_curricular();
$resultado = $model->actua_Programa_Curric($id, $programa, $coordinador, $telefono, $correo);

if ($resultado === true) {
    $_SESSION['success'] = "Programa actualizado con éxito";
} else {
    $_SESSION['error'] = "No se pudo actualizar el programa";
}

header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
exit();
?>
