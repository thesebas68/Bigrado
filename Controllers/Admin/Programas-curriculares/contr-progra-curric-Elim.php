<?php
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

$id = $_POST['id'] ?? null;
if (!$id) {
    $_SESSION['error'] = "ID no válido";
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

$model = new Programa_curricular();
$resultado = $model->elim_Programa_Curric($id);

if ($resultado === true) {
    $_SESSION['success'] = "Programa eliminado";
} else {
    $_SESSION['error'] = "No se pudo eliminar el programa";
}

header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
exit();
