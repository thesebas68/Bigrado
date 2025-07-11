<?php
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

$modelo = new Programa_curricular();

$nombre = $_POST['nombre'] ?? '';
$sede = $_POST['sedeCurri'] ?? '';
$facultad = $_POST['facultadCurri'] ?? '';
$formacion = $_POST['nivelFormacion'] ?? '';

$resultados = $modelo->filtrarProgramasCurriculares($nombre, $sede, $facultad, $formacion);

if (!empty($resultados)) {
    $_SESSION['resultados_filtrados'] = $resultados;
} else {
    $_SESSION['error'] = "No se encontraron programas con los filtros aplicados.";
}

header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
exit();
