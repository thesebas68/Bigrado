<?php
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

session_start();

// Verificar sesión y permisos de manera más segura
if (!isset($_SESSION["Rol_usuario"]) || $_SESSION["Rol_usuario"] !== "Administrador" || 
    !isset($_SESSION["Estado_usuario"]) || $_SESSION["Estado_usuario"] !== "A") {
    // Usuario sin permisos
    $_SESSION['error'] = "No tienes permisos para esta acción";
    header("Location: ../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// Verificar que sea una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Método no permitido";
    header("Location:../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

try {
    // Validar y sanitizar entradas
    $nom_Prog_Curr = $_POST["programaCurri"] ?? null;
    $coord_Prog_Curr = $_POST["coordinadorCurri"]?? null;
    $tel_Prog_Curr = $_POST["telefonoCurri"]?? null  ;
    $correo_Prog_Curr = $_POST["correoCurri"] ?? null;

    // Validaciones adicionales
    if (empty($nom_Prog_Curr) || empty($coord_Prog_Curr) || empty($tel_Prog_Curr) || empty($correo_Prog_Curr)) {
        throw new Exception("Todos los campos son obligatorios");
    }

    if (!filter_var($correo_Prog_Curr, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("El correo electrónico no es válido");
    }

    // Instancia del modelo
    $programaCurricular = new Programa_Curricular();

    $respuesta = $programaCurricular->insert_Programa_Curric(
        $nom_Prog_Curr,
        $coord_Prog_Curr,
        $tel_Prog_Curr,
        $correo_Prog_Curr
    );

    if ($respuesta instanceof Exception) {
        
    

        // Éxito - usar sesión para mensaje en lugar de JavaScript
        $_SESSION['success'] = "Programa curricular registrado correctamente";
        header("Location:../../../Views/Page/Admin/programas-curriculares.php");
        exit();
}

} catch (Exception $e) {
    // Manejo centralizado de errores
    $_SESSION['error'] = "Error al registrar el programa curricular: " . $e->getMessage();
    header("Location:../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}
?>