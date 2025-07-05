<?php
session_start();

if ($_SESSION["Rol_usuario"] == "Administrador") {
    include "../../../Models/Programa_Curricular/models-Programa_curricular.php";
    
    $objeto = new Programa_curricular();
    $respuesta = $objeto->elim_Programa_Curric($_POST["id_programa"]);
    
    if ($respuesta instanceof Exception) {
        $_SESSION['mensaje'] = [
            'tipo' => 'error',
            'texto' => 'Error al eliminar: ' . $respuesta->getMessage()
        ];
    } else if ($respuesta) {
        $_SESSION['mensaje'] = [
            'tipo' => 'success',
            'texto' => 'Programa eliminado correctamente'
        ];
    } else {
        $_SESSION['mensaje'] = [
            'tipo' => 'error',
            'texto' => 'Error desconocido al eliminar'
        ];
    }
    
    header('Location: ../../../Views/Page/Admin/programas-curriculares.php');
    exit;
}
?>