<?php
ob_start();
session_start();
require_once "../../Models/Login/models-login_Usuario.php";
require_once '../contr-config.php';

header('Content-Type: application/json'); // Establecer el tipo de contenido como JSON

$response = ['success' => false];

// 1. Verificar si se envió el formulario correctamente
if (!isset($_POST['Correo_Electronico']) || !isset($_POST['clave']) || !isset($_POST['g-recaptcha-response'])) {
    $response['error'] = 'Datos incompletos o reCAPTCHA no verificado.';
    echo json_encode($response);
    exit;
}

// Verificar reCAPTCHA
$secretKey = "6LdZUmwrAAAAAP2hDoRnHy4W6T-7jJ-FB2QR_d6m";
$recaptchaResponse = $_POST['g-recaptcha-response'];

if (empty($recaptchaResponse)) {
    $response['error'] = 'Por favor verifique el reCAPTCHA.';
    echo json_encode($response);
    exit;
}

$verificacion = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptchaResponse}");
$respuestaRecaptcha = json_decode($verificacion);

if (!$respuestaRecaptcha->success) {
    $response['error'] = 'Verificación reCAPTCHA fallida. Intente nuevamente.';
    echo json_encode($response);
    exit;
}

// 2. Validar login
$correo = $_POST['Correo_Electronico'];
$claveIngresada = $_POST['clave'];

$login = new LoginUsuario();

try {
    $usuarioDB = $login->inicio_Sesion($correo);

    if (!$usuarioDB) {
        $response['error'] = 'Usuario no encontrado.';
        echo json_encode($response);
        exit;
    }

    if (password_verify($claveIngresada, $usuarioDB['Clave_hash'])) {
        $_SESSION["id"] = $usuarioDB['id'];
        $_SESSION["Rol_usuario"] = $usuarioDB['Rol_usuario'];
        $_SESSION["Estado_usuario"] = $usuarioDB['Estado_usuario'];
        $_SESSION["Nombres"] = $usuarioDB['Nombres'];
        $_SESSION["Apellidos"] = $usuarioDB['Apellidos'];

        // Determinar la redirección
        if ($_SESSION["Rol_usuario"] == 1 && $_SESSION["Estado_usuario"] == "A") {
            $response['redirect'] = BASE_PATH . '/Views/Page/Admin/inicio.php';
        } elseif ($_SESSION["Rol_usuario"] == 2 && $_SESSION["Estado_usuario"] == "A") {
            $response['redirect'] = BASE_PATH . '/Views/Page/Profesional/inicio_profesional.php';
        } else {
            $response['redirect'] = BASE_PATH . '/Views/Page/estudiante/estudiante.html';
        }
        
        $response['success'] = true;
        echo json_encode($response);
        exit;
    } else {
        $response['error'] = 'Credenciales incorrectas.';
        echo json_encode($response);
        exit;
    }
} catch (Exception $e) {
    error_log("Error en login: " . $e->getMessage());
    $response['error'] = 'Error en el servidor.';
    echo json_encode($response);
    exit;
}

ob_end_flush();
?>