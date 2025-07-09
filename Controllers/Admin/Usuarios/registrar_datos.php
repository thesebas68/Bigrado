<?php
session_start(); 

include_once '../../../Models/Admin/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_documento = $_POST['tipo_documento']; 
    $numero_documento = $_POST['numero_documento'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    $rol = $_POST['rol']; // Ej: Administrador, Profesional, Estudiante

    // Validar contraseñas
    if ($contrasena !== $confirmar_contrasena) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Contraseña no coincide',
            'mensaje' => 'Las contraseñas ingresadas no coinciden.'
        ];
        header('Location: ../../../Views/Page/Admin/inicio.php');
        exit();
    }

    // Mapear rol a ID
    $roles = [
        "Administrador" => 1,
        "Profesional" => 2,
        "Estudiante" => 3
    ];

    $id_rol = $roles[$rol] ?? null;

    if (!$id_rol) {
        $_SESSION['alerta'] = [
            'tipo' => 'warning',
            'titulo' => 'Rol no válido',
            'mensaje' => 'Seleccione un rol válido para continuar.'
        ];
        header('Location: ../../../Views/Page/Admin/inicio.php');
        exit();
    }

    $registrar = new crear_usuario();
    $respuesta = $registrar->registrar($nombre, $apellido, $tipo_documento, $numero_documento, $correo, $contrasena, $id_rol);

    if ($respuesta instanceof Exception) {
        $mensaje = ($respuesta->getCode() == 23000)
            ? 'El usuario ya existe. Verifique cédula o correo.'
            : 'Error al conectar con la base de datos.';
        
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Error al registrar',
            'mensaje' => $mensaje
        ];
    } else {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => 'Registro exitoso',
            'mensaje' => 'Usuario creado correctamente.'
        ];
    }

    header('Location: ../../../Views/Page/Admin/inicio.php');
    exit();
}
?>
