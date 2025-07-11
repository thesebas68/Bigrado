<?php

// Determinar a qué archivo enviar según el botón presionado
if (isset($_POST['excel'])) {
    // Dirige al controlador de Excel
    header("Location: reporte-xls-prog-curricular.php");
    exit();
}

if (isset($_POST['pdf'])) {
    // Dirige al controlador de PDF
    header("Location: reporte-pdf-prog-curricular.php");
    exit();
}


?>