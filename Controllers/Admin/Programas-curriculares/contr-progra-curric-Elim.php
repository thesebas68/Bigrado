<?php
session_start();
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// Validar método
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Método no permitido',
        'mensaje' => 'Solo se permite el acceso por formulario POST.'
    ];
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// Validar ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$usuario_actualizacion = $_SESSION['correo_usuario'] ?? 'sistema@autogenerado';

if (!$id) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'ID inválido',
        'mensaje' => 'El ID del programa curricular es inválido o no se recibió correctamente.'
    ];
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// Lógica de eliminación
try {
    $modelo = new Programa_curricular();
    $resultado = $modelo->elim_Programa_Curric($id);

    if ($resultado === true) {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => '¡Eliminado!',
            'mensaje' => 'El programa curricular ha sido eliminado exitosamente.'
        ];
    } else {
        throw new Exception("No se pudo eliminar el programa curricular.");
    }

} catch (Exception $e) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Error al eliminar',
        'mensaje' => $e->getMessage()
    ];
}

// Redireccionar a la vista
header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
exit();
