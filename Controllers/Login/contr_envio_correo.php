<?php
session_start();
// Incluir el modelo de usuario para manejar la lógica de inicio de sesión
require_once '../../Models/Login/models-login_Usuario.php';

if (isset($_POST['send'])) {
    if (!empty($_POST['Correo_Electronico'])) {
        $correo = $_POST['Correo_Electronico'];

        $login = new LoginUsuario();
        $correoDB = $login->consultarUsuarioPorCorreo($correo);

        if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            if ($correoDB && count($correoDB) > 0) {
                echo "El correo se ha enviado correctamente a: $correo";
                // Aquí deberías llamar a tu función para enviar el correo
            } else {
                $_SESSION['error'] = "El correo electrónico no está registrado.";
            }
        } else {
            $_SESSION['error'] = "El correo electrónico es inválido.";
        }
    } else {
        $_SESSION['error'] = "Por favor, ingrese un correo electrónico.";
    }

    // Redireccionar a la página de restablecimiento de contraseña
    header("Location: ../../Views/Page/Login/Restablecer-pass.php");
    exit();
}
?>