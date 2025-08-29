<?php
// Iniciar sesión AL PRINCIPIO
session_start();

include_once '../../../Models/Profesional/profesional.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar campos obligatorios
    $camposRequeridos = ['rol', 'nombre', 'apellido', 'tipo_id', 'numero_id', 
                        'correo', 'password', 'c_password'];
    
    $faltantes = [];
    foreach ($camposRequeridos as $campo) {
        if (empty($_POST[$campo])) {
            $faltantes[] = $campo;
        }
    }

    if (!empty($faltantes)) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Campos incompletos',
            'mensaje' => 'Los siguientes campos son requeridos: ' . implode(', ', $faltantes)
        ];
        header('Location: ../../../Views/Page/Profesional/inicio_profesional.php');
        exit();
    }

    // Asignar variables con operador ternario para evitar warnings
    $rol = $_POST['rol'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $tipo_id = $_POST['tipo_id'] ?? ''; 
    $numero_id = $_POST['numero_id'] ?? '';
    $fecha_nac = $_POST['fecha_nac'] ?? null;
    $lugar_nac = $_POST['lugar_nac'] ?? null;
    $genero = $_POST['crear_genero'] ?? null;
    $nacionalidad = $_POST['nacionalidad'] ?? null;
    $direccion = $_POST['direccion'] ?? null;
    $ciudad = $_POST['ciudad'] ?? null;
    $departamento = $_POST['departamento'] ?? null;
    $correo = $_POST['correo'] ?? '';
    $telefono = $_POST['telefono'] ?? null;
    $password = $_POST['password'] ?? '';
    $conf_password = $_POST['c_password'] ?? '';

    // Validar contraseñas
    if ($password !== $conf_password) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Contraseña no coincide',
            'mensaje' => 'Las contraseñas ingresadas no coinciden.'
        ];
        header('Location: ../../../Views/Page/Profesional/inicio_profesional.php');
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
        header('Location: ../../../Views/Page/Profesional/inicio_profesional.php');
        exit();
    }

    // Procesar foto
    $rutaDestino = null;
    if (isset($_FILES['fotoInput']) && $_FILES['fotoInput']['error'] === UPLOAD_ERR_OK) {
        $nombreFoto = $_FILES['fotoInput']['name'];
        $rutaTemporal = $_FILES['fotoInput']['tmp_name'];
        $directorioDestino = '../../../Assets/Uploads/Usuarios/';

        // Crear directorio si no existe
        if (!is_dir($directorioDestino)) {
            mkdir($directorioDestino, 0755, true);
        }

        $extension = pathinfo($nombreFoto, PATHINFO_EXTENSION);
        $nombreUnico = uniqid() . '.' . $extension;
        $rutaDestino = $directorioDestino . $nombreUnico;
        
        if (!move_uploaded_file($rutaTemporal, $rutaDestino)) {
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error al subir imagen',
                'mensaje' => 'No se pudo guardar la foto de perfil.'
            ];
        header('Location: ../../../Views/Page/Profesional/inicio_profesional.php');
            exit();
        }
    }

    // Registrar usuario
    $registrar = new crear_usuario();
    try {
    $respuesta = $registrar->registrar(
        $id_rol, 
        $rutaDestino,
        $nombre, 
        $apellido, 
        $tipo_id, 
        $numero_id, 
        $fecha_nac, 
        $lugar_nac, 
        $genero, 
        $nacionalidad, 
        $direccion, 
        $ciudad, 
        $departamento, 
        $correo, 
        $telefono, 
        $password
    );

    if ($respuesta === true) {
        $_SESSION['alerta'] = [
            'tipo' => 'success',
            'titulo' => 'Registro exitoso',
            'mensaje' => 'Usuario creado correctamente.'
        ];
    } else {
        throw new Exception("No se pudo registrar el usuario (respuesta falsa)");
    }
    } catch (Exception $e) {
        // Eliminar foto si hubo error después de subirla
        if ($rutaDestino && file_exists($rutaDestino)) {
            unlink($rutaDestino);
        }

        $mensaje = 'Error al registrar el usuario: ' . $e->getMessage();
        
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Error al registrar',
            'mensaje' => $mensaje
        ];
        
        // Para depuración (remover en producción)
        error_log("Error en controlador: " . $e->getMessage());
        var_dump($e->getMessage()); // Solo para desarrollo
    }

    // Redirección final (asegúrate que esta ruta sea correcta)
        header('Location: ../../../Views/Page/Profesional/inicio_profesional.php');
    exit();
}