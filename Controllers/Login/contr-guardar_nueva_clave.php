<?php
require_once '../../Models/Login/models-login_Usuario.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $nuevaClave = $_POST['clave'];
    
    $usuarioModel = new LoginUsuario();
    $usuario = $usuarioModel->verificarToken($token);
    
    if ($usuario) {
        $correo = $usuario['Correo_Electronico'];
        $claveHash = password_hash($nuevaClave, PASSWORD_BCRYPT);
        
        if ($usuarioModel->actualizarContraseña($correo, $claveHash)) {
            $_SESSION['mensaje'] = 'Contraseña actualizada correctamente.';
            header('Location: ../../Views/Page/Login/login.php');
            exit();
        } else {
            $_SESSION['error'] = 'Error al actualizar la contraseña.';
            header("Location: ../../Views/Page/Login/Restablecer-pass.php?token=$token");
            exit();
        }
    } else {
        $_SESSION['error'] = 'Token inválido o expirado.';
        header('Location: ../../Views/Page/Login/Recuperar-pass.php');
        exit();
    }
}
?>