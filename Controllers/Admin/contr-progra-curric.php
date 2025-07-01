<?php
require_once "../../Models/Programa_Curricular/models-Programa_curricular.php";

session_start();

// Verificar si el usuario tiene perfil de Administrador
if (isset($_SESSION["Rol_usuario"]) && $_SESSION["Rol_usuario"] === "Administrador" && isset($_SESSION["Estado_usuario"]) && $_SESSION["Estado_usuario"] === "A") {

    // Variables del formulario
    $nom_Prog_Curr = $_POST['programaCurri'];
    $coord_Prog_Curr = $_POST['coordinadorCurri'];
    $tel_Prog_Curr = $_POST['telefonoCurri'];
    $correo_Prog_Curr = $_POST['correoCurri'];
 
    // Instancia del modelo
    $programaCurricular = new Programa_Curricular();

    $respuesta = $programaCurricular->insert_Programa_Curric(
        $nom_Prog_Curr,
        $coord_Prog_Curr,
        $tel_Prog_Curr,
        $correo_Prog_Curr
    );

    // Comprobación del resultado
    if ($respuesta instanceof Exception) {
        echo "<script>
                alert('Error al registrar el programa curricular: " . $respuesta->getMessage() . "');
                location.href='../../Views/Page/Admin/programas-curriculares.php';
              </script>";
    } else {
        echo "<script>
                alert('Programa curricular registrado correctamente');
                location.href='../../Views/Page/Admin/programas-curriculares.php';
              </script>";
    }

} else {
    // Usuario sin permisos
    echo "<script>
            alert('No tienes permisos para registrar esta información');
            location.href='../../Views/Page/Admin/programas-curriculares.php';
          </script>";
}
?>
