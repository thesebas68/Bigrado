<?php
session_start();

if ($_SESSION["Rol_usuario"] == "Administrador") {
    include "../../../Models/Programa_Curricular/models-Programa_curricular.php";
    
    $objeto = new Programa_curricular();
    $respuesta = $objeto->actua_Programa_Curric(
        $_POST["id_programa"],
        $_POST["programa"],
        $_POST["coordinador"],
        $_POST["telefono"],
        $_POST["correo"]
    );
    
    if ($respuesta instanceof Exception) {
        $_SESSION['mensaje'] = [
            'tipo' => 'error',
            'texto' => 'Error al actualizar: ' . $respuesta->getMessage()
        ];
    } else if ($respuesta) {
        $_SESSION['mensaje'] = [
            'tipo' => 'success',
            'texto' => 'Programa actualizado correctamente'
        ];
    } else {
        $_SESSION['mensaje'] = [
            'tipo' => 'error',
            'texto' => 'Error desconocido al actualizar'
        ];
    }
    
    header('Location: ../../../Views/Page/Admin/programas-curriculares.php');
    exit;
}
?>