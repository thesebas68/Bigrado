<?php
// Inicia la sesión para manejar mensajes y datos entre peticiones
session_start();
// Importa el modelo de Programa Curricular para acceder a sus métodos
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// Verificar que la solicitud se haya hecho mediante el método POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Si no es POST, se guarda una alerta en sesión y se redirige
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Método no permitido',
        'mensaje' => 'Acción no válida. Solo se permite mediante formulario.'
    ];
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// Recuperar y sanitizar los datos del formulario enviados por POST
// La sanitización de datos es el proceso de modificar o eliminar información sensible o confidencial de un conjunto de datos para 
// proteger la privacidad y seguridad de la información, cumplir con regulaciones y preparar los datos para su uso seguro. 
$id                 = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$programa           = filter_input(INPUT_POST, 'programa', FILTER_SANITIZE_STRING);
$sede               = filter_input(INPUT_POST, 'sede', FILTER_SANITIZE_STRING);
$facultad           = filter_input(INPUT_POST, 'facultad', FILTER_SANITIZE_STRING);
$coordinador        = filter_input(INPUT_POST, 'coordinador', FILTER_SANITIZE_STRING);
$telefono           = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
$correo             = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$nivel_formacion    = filter_input(INPUT_POST, 'nivelformacion', FILTER_SANITIZE_STRING);

// Recupera el usuario que realiza la actualización desde la sesión, o usa uno genérico si no está definido
$usuario_actualizacion = $_SESSION['correo_usuario'] ?? 'sistema@autogenerado';

// Validar que todos los campos requeridos estén presentes y sean válidos
if (
    !$id || empty($programa) || empty($sede) || empty($facultad) ||
    empty($coordinador) || empty($telefono) || !$correo || empty($nivel_formacion)
) {
    // Si algún dato falta o es inválido, se guarda una alerta en sesión y se redirige
    $_SESSION['alerta'] = [
        'tipo' => 'warning',
        'titulo' => 'Campos incompletos',
        'mensaje' => 'Todos los campos son obligatorios y deben ser válidos.'
    ];
    // Redirige al usuario de vuelta a la página
    header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
    exit();
}

// Intentar actualizar el programa curricular
try {
    // Crear una instancia del modelo
    $modelo = new Programa_Curricular();
    // Llamar al método para actualizar el programa con los datos proporcionados
    $resultado = $modelo->actua_Programa_Curric(
        $id,
        $programa,
        $sede,
        $facultad,
        $coordinador,
        $telefono,
        $correo,
        $nivel_formacion,
        $usuario_actualizacion
    );
    // Verificar si la actualización fue exitosa
    if ($resultado === true) {
        // Guardar mensaje de éxito
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => '¡Actualizado!',
            'mensaje' => 'El programa curricular se actualizó correctamente.'
        ];
    } else {
        // Si no fue exitoso, lanzar una excepción genérica
        throw new Exception("Error desconocido al actualizar.");
    }

} catch (Exception $e) {
    // Captura cualquier error durante la actualización y guarda un mensaje de error en sesión
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Error al actualizar',
        'mensaje' => $e->getMessage()
    ];
}

// Redirige al usuario de vuelta a la página
header("Location: ../../../Views/Page/Admin/programas-curriculares.php");
// Finaliza el script para evitar ejecución adicional
exit();
