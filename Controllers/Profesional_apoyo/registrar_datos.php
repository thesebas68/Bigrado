<?php
session_start();
include_once '../../Models/Profesional/profesional.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_documento = $_POST['tipo_documento']; 
    $numero_documento = $_POST['numero_documento'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    $rol = $_POST['rol'];

    // Validar contraseñas
    if ($contrasena !== $confirmar_contrasena) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Contraseña no coincide',
            'mensaje' => 'Las contraseñas ingresadas no coinciden.'
        ];
        header('Location: ../../Views/Page/Profesional/inicio_profesional.php');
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
        header('Location: ../../Views/Page/Profesional/inicio_profesional.php');
        exit();
    }

    try {
        $registrar = new crear_usuario();
        $respuesta = $registrar->registrar($nombre, $apellido, $tipo_documento, $numero_documento, $correo, $contrasena, $id_rol);

        if ($respuesta === true) {
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => 'Registro exitoso',
                'mensaje' => 'Usuario creado correctamente.'
            ];
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo registrar el usuario. Intente nuevamente.'
            ];
        }

    } catch (PDOException $e) {
        $mensaje = ($e->getCode() == 23000)
            ? 'El usuario ya existe. Verifique cédula o correo.'
            : 'Error en la base de datos.';

        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Error al registrar',
            'mensaje' => $mensaje
        ];
    }

    header('Location: ../../Views/Page/Profesional/inicio_profesional.php');
    exit();
}
?>
