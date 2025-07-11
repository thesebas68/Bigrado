<?php
// Habilitar el manejo de sesiones
session_start();

// Recibir y validar los parámetros del formulario
$filtros = [
    'sedeCurri' => !empty($_POST['sedeCurri']) ? $_POST['sedeCurri'] : null,
    'facultadCurri' => !empty($_POST['facultadCurri']) ? $_POST['facultadCurri'] : null,
    'nivelFormacion' => !empty($_POST['nivelFormacion']) ? $_POST['nivelFormacion'] : null
];

// Guardar los filtros en sesión para usarlos en los reportes
$_SESSION['reporte_filtros'] = $filtros;

// Redirigir según el botón presionado
if (isset($_POST['excel'])) {
    header("Location: reporte-xls-prog-curricular.php");
} elseif (isset($_POST['pdf'])) {
    header("Location: reporte-pdf-prog-curricular.php");
} else {
    // Redirigir a alguna página de error si no se presionó ningún botón
    header("Location: error.php");
}
exit();
?>