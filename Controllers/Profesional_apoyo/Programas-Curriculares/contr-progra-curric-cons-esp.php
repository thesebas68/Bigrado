<!-- Controlador para consultas específicas de programas curriculares -->
<?php
// Inicia la sesión para poder almacenar datos temporales entre peticiones
session_start();
// Incluye el archivo del modelo que contiene la lógica de acceso a datos
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// Crea una instancia del modelo para trabajar con programas curriculares
$modelo = new Programa_curricular();

// Obtiene los datos enviados por el formulario mediante POST
// Si no se reciben, se asigna una cadena vacía por defecto
$nombre = $_POST['nombre'] ?? '';
$sede = $_POST['sedeCurri'] ?? '';
$facultad = $_POST['facultadCurri'] ?? '';
$formacion = $_POST['nivelFormacion'] ?? '';

// Llama al método del modelo para filtrar los programas curriculares según los criterios
$resultados = $modelo->filtrarProgramasCurriculares($nombre, $sede, $facultad, $formacion);

// Verifica si se encontraron resultados con los filtros aplicados
if (!empty($resultados)) {
    // Guarda los resultados en la sesión para mostrarlos en la siguiente vista
    $_SESSION['resultados_filtrados'] = $resultados;
} else {
    // Si no se encontraron resultados, guarda un mensaje de error en la sesión
    $_SESSION['error'] = "No se encontraron programas con los filtros aplicados.";
}

// Redirige al usuario de vuelta a la página
header("Location: ../../../Views/Page/Profesional/programas_curriculares_profesional.php");
// Finaliza el script para evitar que se sigan ejecutando instrucciones
exit();