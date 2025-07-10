<?php
session_start();

include_once '../../../Models/Admin/models-usuarios.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Capturar los datos del formulario
    $id_usuario = $_POST['id_usuario'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $rol = $_POST['rol'];

    // 2. Instanciar el modelo
    $usuario = new crear_usuario();

    // 3. Ejecutar la actualización
    $respuesta = $usuario->actualizar($id_usuario, $nombre, $apellido, $correo, $rol);

    // 4. Validar la respuesta
    if ($respuesta instanceof Exception) {
        if ($respuesta->getCode() == 23000) {
            echo "<script>
                alert('El usuario ya existe. Verifique el correo electrónico.');
                location.href='../../../Views/Page/Admin/inicio.php';
            </script>";
        } else {
            echo "<script>
                alert('Error de conexión, intente más tarde.');
                location.href='../../../Views/Page/Admin/inicio.php';
            </script>";
        }
    } elseif ($respuesta === true) {
        echo "<script>
            alert('Datos actualizados correctamente.');
            location.href='../../../Views/Page/Admin/inicio.php';
        </script>";
    }
}
?><?php
session_start();

include_once '../../../Models/Admin/models-usuarios.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Capturar los datos del formulario
        $id_usuario = $_POST['id_usuario'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $correo = $_POST['correo'];
        $rol = $_POST['rol'];
        $tipo_id = $_POST['tipo_id'];
        $numero_id = $_POST['numero_id'];
        // Capturar los demás campos...

        // 2. Manejar la foto de perfil si se subió
        $rutaFoto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $nombreFoto = $_FILES['foto']['name'];
            $rutaTemporal = $_FILES['foto']['tmp_name'];
            $directorioDestino = '../../../Assets/Uploads/Usuarios/';

            // Validar tipo de archivo
            $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = strtolower(pathinfo($nombreFoto, PATHINFO_EXTENSION));
            
            if (!in_array($extension, $extensionesPermitidas)) {
                $_SESSION['alerta'] = [
                    'tipo' => 'error',
                    'titulo' => 'Formato no válido',
                    'mensaje' => 'Solo se permiten imágenes JPG, PNG o GIF'
                ];
                header('Location: ../../../Views/Page/Admin/usuarios.php');
                exit();
            }

            // Validar tamaño (máximo 2MB)
            if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                $_SESSION['alerta'] = [
                    'tipo' => 'error',
                    'titulo' => 'Archivo muy grande',
                    'mensaje' => 'La imagen no debe superar los 2MB'
                ];
                header('Location: ../../../Views/Page/Admin/usuarios.php');
                exit();
            }

            // Crear directorio si no existe
            if (!is_dir($directorioDestino)) {
                mkdir($directorioDestino, 0755, true);
            }

            // Generar nombre único y mover el archivo
            $nombreUnico = uniqid('user_') . '.' . $extension;
            $rutaDestino = $directorioDestino . $nombreUnico;
            
            if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
                $rutaFoto = $rutaDestino;
                
                // Eliminar la foto anterior si existe
                if (!empty($_POST['foto_actual']) && file_exists($_POST['foto_actual'])) {
                    unlink($_POST['foto_actual']);
                }
            } else {
                $_SESSION['alerta'] = [
                    'tipo' => 'error',
                    'titulo' => 'Error al subir imagen',
                    'mensaje' => 'No se pudo guardar la foto de perfil.'
                ];
                header('Location: ../../../Views/Page/Admin/usuarios.php');
                exit();
            }
        } else {
            // Mantener la foto actual si no se subió una nueva
            $rutaFoto = $_POST['foto_actual'] ?? null;
        }

        // 3. Instanciar el modelo
        $usuario = new crear_usuario();

        // 4. Ejecutar la actualización
        $respuesta = $usuario->editar(
            $id_usuario,
            $rutaFoto,
            $nombre,
            $apellido,
            $tipo_id,
            $numero_id,
            $_POST['fecha_nac'],
            $_POST['lugar_nac'],
            $_POST['genero'],
            $_POST['nacionalidad'],
            $_POST['direccion'],
            $_POST['ciudad'],
            $_POST['departamento'],
            $correo,
            $_POST['telefono'],
            null // Password (opcional)
        );

        // 5. Manejar la respuesta
        if ($respuesta instanceof Exception) {
            if ($respuesta->getCode() == 23000) {
                $_SESSION['alerta'] = [
                    'tipo' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'El correo o número de identificación ya existen'
                ];
            } else {
                $_SESSION['alerta'] = [
                    'tipo' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Error al actualizar el usuario: ' . $respuesta->getMessage()
                ];
            }
        } elseif ($respuesta === true) {
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Usuario actualizado correctamente'
            ];
        }
    } catch (Exception $e) {
        $_SESSION['alerta'] = [
            'tipo' => 'error',
            'titulo' => 'Error',
            'mensaje' => 'Excepción: ' . $e->getMessage()
        ];
    }

    // Redireccionar
    header("Location: ../../../Views/Page/Admin/usuarios.php");
    exit();
} else {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Error',
        'mensaje' => 'Método no permitido'
    ];
    header("Location: ../../../Views/Page/Admin/usuarios.php");
    exit();
}
?>