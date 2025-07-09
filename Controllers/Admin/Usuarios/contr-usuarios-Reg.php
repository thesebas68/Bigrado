<?php
include_once '../../../Models/Admin/models-usuarios.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rol = $_POST['rol']; // Ej: Administrador, Profesional, Estudiante
    $foto = $_FILES['fotoInput'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_id = $_POST['tipo_id']; 
    $numero_id = $_POST['numero_id'];
    $fecha_nac = $_POST['fecha_nac'];
    $lugar_nac = $_POST['lugar_nac'];
    $genero = $_POST['genero'];
    $nacionalidad = $_POST['nacionalidad'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $departamento = $_POST['departamento'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $password = $_POST['password'];
    $conf_password = $_POST['c_password'];


    // Validar contraseñas
    if ($password !== $conf_password) {
        echo "<script>
            alert('Las contraseñas no coinciden');
            location.href='../../../Views/Page/Admin/usuarios.php';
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
            location.href='../../../Views/Page/Admin/usuarios.php';
            </script>";
        exit();
    }

    // Procesar foto si se envió
    $rutaDestino = null;
    if (isset($_FILES['fotoInput']) && $_FILES['fotoInput']['error'] === UPLOAD_ERR_OK) {
        $nombreFoto = $_FILES['fotoInput']['name'];
        $rutaTemporal = $_FILES['fotoInput']['tmp_name'];
        $directorioDestino = '../../../Assets/Uploads/Usuarios/';

        // Crear directorio si no existe
        if (!is_dir($directorioDestino)) {
            mkdir($directorioDestino, 0755, true);
        }

        $rutaDestino = $directorioDestino . uniqid() . '-' . basename($nombreFoto);
        move_uploaded_file($rutaTemporal, $rutaDestino);
    }

    $registrar = new crear_usuario();
    $respuesta = $registrar->registrar($id_rol, $foto, $nombre, $apellido, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $password);


    if ($respuesta instanceof Exception) {
        if ($respuesta->getCode() == 23000) {
            echo "<script>
                alert('El usuario ya existe, verifique cédula o correo electrónico');
                location.href='../../../Views/Page/Admin/usuarios.php';
            </script>";
        } else {
            echo "<script>
                alert('Error de conexión, intente más tarde');
                location.href='../../../Views/Page/Admin/usuarios.php';
            </script>";
        }
    } elseif ($respuesta === true) {
        echo "<script>
            alert('Registro exitoso, datos registrados correctamente');
            location.href='../../../Views/Page/Admin/usuarios.php';
        </script>";
    }
}
?>
