<?php
include_once '../../Models/Profesional/profesional.php';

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
        echo "<script>
            alert('Las contraseñas no coinciden');
            location.href='../../Views/Page/Profesional/inicio_profesional.php';
        </script>";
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
        echo "<script>
            alert('Rol no válido');
            location.href='../../Views/Page/Profesional/inicio_profesional.php';
            </script>";
        exit();
    }

    $registrar = new crear_usuario();
    $respuesta = $registrar->registrar($nombre, $apellido, $tipo_documento, $numero_documento, $correo, $contrasena, $id_rol);


    if ($respuesta instanceof Exception) {
        if ($respuesta->getCode() == 23000) {
            echo "<script>
                alert('El usuario ya existe, verifique cédula o correo electrónico');
                location.href='../../Views/Page/Profesional/inicio_profesional.php';
            </script>";
        } else {
            echo "<script>
                alert('Error de conexión, intente más tarde');
                location.href='../../Views/Page/Profesional/inicio_profesional.php';
            </script>";
        }
    } elseif ($respuesta === true) {
        echo "<script>
            alert('Registro exitoso, datos registrados correctamente');
            location.href='../../Views/Page/Profesional/inicio_profesional.php';
        </script>";
    }
}
?>
