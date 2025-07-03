<?php
ob_start();
session_start();

require_once "../../Models/Login/models-login_Usuario.php";

// 1. Validar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Método no permitido';
    header("Location: ../../Views/Page/Login/Register.html");
    exit();
}

// 2. Validar y sanitizar entradas
try {
    $nombres = filter_input(INPUT_POST, 'name_User', FILTER_SANITIZE_STRING);
    $apellidos = filter_input(INPUT_POST, 'apellido_User', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email_User', FILTER_SANITIZE_EMAIL);
    $clave = $_POST['password_User'] ?? '';
    
    // Validaciones
    if (empty($nombres) || empty($apellidos) || empty($email) || empty($clave)) {
        throw new Exception('Todos los campos son obligatorios');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('El correo electrónico no es válido');
    }

    // 3. Cifrar contraseña
    $claveHash = password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]);
    if ($claveHash === false) {
        throw new Exception('Error al cifrar la contraseña');
    }

    // 4. Registrar usuario
    $registro = new LoginUsuario();
    $resultado = $registro->registro_Usuario($nombres, $apellidos, $email, $claveHash);

    // 5. Manejar respuesta (versión mejorada)
    if ($resultado === true) {
        // Registro exitoso pero sin datos de usuario (ajusta según tu modelo)
        $_SESSION['registro_exitoso'] = true;
        header("Location: ../../Views/Page/Login/login.html");
        exit();
    } elseif (is_array($resultado) && !empty($resultado)) {
        // Registro exitoso con datos de usuario
        $_SESSION['usuario'] = [
            'id' => $resultado[0][0] ?? null,
            'rol' => $resultado[0][17] ?? null
        ];
        header("Location: ../../Views/Page/Login/login.html");
        exit();
    } else {
        // Registro fallido
        throw new Exception('No se pudo completar el registro');
    }

} catch (Exception $e) {
    error_log('Error en registro: ' . $e->getMessage());
    $_SESSION['error'] = $e->getMessage();
    header("Location: ../../Views/Page/Login/Register.html");
    exit();
}

ob_end_flush();
?>