<?php
ob_start(); // Iniciar el buffer de salida
session_start(); // Siempre al inicio
require_once "../../Models/Login/models-login_Usuario.php";

// 1. Verificar si se envió el formulario correctamente
if (!isset($_POST['Correo_Electronico']) || !isset($_POST['clave']) || !isset($_POST['g-recaptcha-response'])) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'mensaje' => 'Datos incompletos o reCAPTCHA no verificado.'
    ];
    header("Location:../../Views/Page/Login/login.html");
    exit;
}

// Verificar reCAPTCHA
$secretKey = "6LdZUmwrAAAAAP2hDoRnHy4W6T-7jJ-FB2QR_d6m"; // Clave secreta proporcionada por Google
$recaptchaResponse = $_POST['g-recaptcha-response'];

if (empty($recaptchaResponse)) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'mensaje' => 'Por favor verifique el reCAPTCHA.'
    ];
    header("Location:../../Views/Page/Login/login.html");
    exit;
}

// Verificar con la API de Google
$verificacion = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptchaResponse}");
$respuestaRecaptcha = json_decode($verificacion);

if (!$respuestaRecaptcha->success) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'mensaje' => 'Verificación reCAPTCHA fallida. Intente nuevamente.'
    ];
    header("Location:../../Views/Page/Login/login.html");
    exit;
}
// 2. Validar login
$correo = $_POST['Correo_Electronico'];
$claveIngresada = $_POST['clave'];

$login = new LoginUsuario();

try {
    // Buscar usuario por correo y estado activo
    $usuarioDB = $login->inicio_Sesion($correo);

    if (!$usuarioDB) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'mensaje' => 'Usuario no encontrado.'
        ];
        header("Location: ../../Views/Page/Login/login.html");
        exit;
    }

//     echo "<pre>";
// var_dump($usuarioDB);
// var_dump($claveIngresada);
// echo "</pre>";
// exit;

    // Verificar contraseña con password_verify()
 if (password_verify($claveIngresada, $usuarioDB['Clave'])) {
        $_SESSION["id"] = $usuarioDB['id'];
        $_SESSION["Rol_usuario"] = $usuarioDB['Rol_usuario'];
        $_SESSION["Estado_usuario"] = $usuarioDB['Estado_usuario'];

        // Redirigir según el rol
        if ($_SESSION["Rol_usuario"] == 1 && $_SESSION["Estado_usuario"] == "A") {
            header("Location: ../../Views/Page/Admin/inicio.php");
        } elseif ($_SESSION["Rol_usuario"] == 3 && $_SESSION["Estado_usuario"] == "A") {
            header("Location: ../../Views/Page/Profesional/Profesional.php");
        } else {
            header("Location: ../../Views/Page/estudiante/estudiante.html");
        }
        exit;
    } else {
        $_SESSION['alerta'] = ['tipo' => 'error', 'mensaje' => 'Contraseña incorrecta.'];
        header("Location: ../../Views/Page/Login/login.html");
        exit;
    }
} catch (Exception $e) {
    error_log("Error en login: " . $e->getMessage());
    $_SESSION['alerta'] = ['tipo' => 'error', 'mensaje' => 'Error en el servidor.'];
    header("Location: ../../Views/Page/Login/login.html");
    exit;
}

// Limpiar el buffer de salida
ob_end_flush(); // Finalizar el buffer de salida
?>