<?php
// Habilitar el manejo de sesiones
session_start();

// Recibir y validar los parámetros del formulario
$filtros = [
    'rol' => !empty($_POST['rol']) ? $_POST['rol'] : null,
    'genero' => !empty($_POST['genero']) ? $_POST['genero'] : null,
    'ciudad' => !empty($_POST['ciudad']) ? $_POST['ciudad'] : null,
    'estado' => !empty($_POST['estado']) ? $_POST['estado'] : null
];

// Guardar los filtros en sesión para usarlos en los reportes
$_SESSION['reporte_usuarios'] = $filtros;

// Redirigir según el botón presionado
if (isset($_POST['excel'])) {
    header("Location: reporte-xls-usuarios.php");
} elseif (isset($_POST['pdf'])) {
    header("Location: reporte-pdf-usuarios.php");
} else {
    // Redirigir a alguna página de error si no se presionó ningún botón
    header("Location: error.php");
}
exit();
?>