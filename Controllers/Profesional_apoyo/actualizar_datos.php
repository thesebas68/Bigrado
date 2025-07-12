<?php
session_start();

include_once '../../Models/Profesional/profesional.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validar campos requeridos
        $requiredFields = [
            'id_usuario', 'nombre', 'apellido', 'correo', 'rol', 
            'tipo_id', 'numero_id', 'fecha_nac', 'lugar_nac', 
            'genero', 'nacionalidad', 'direccion', 'ciudad', 
            'departamento', 'telefono'
        ];
        
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("El campo $field es requerido");
            }
        }

        // 1. Capturar los datos del formulario
        $id_usuario = $_POST['id_usuario'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $correo = $_POST['correo'];
        $rol = $_POST['rol'];
        $tipo_id = $_POST['tipo_id'];
        $numero_id = $_POST['numero_id'];
        $fecha_nac = $_POST['fecha_nac'];
        $lugar_nac = $_POST['lugar_nac'];
        $genero = $_POST['genero'];
        $nacionalidad = $_POST['nacionalidad'];
        $direccion = $_POST['direccion'];
        $ciudad = $_POST['ciudad'];
        $departamento = $_POST['departamento'];
        $telefono = $_POST['telefono'];
        $nombre_emergencia = $_POST['nombre_emergencia'] ?? null;
        $parentesco = $_POST['parentesco'] ?? null;
        $telefono_emergencia = $_POST['telefono_emergencia'] ?? null;

        // 2. Manejar la foto de perfil
        $rutaFoto = $_POST['foto_actual'] ?? null;
        
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $nombreFoto = $_FILES['foto']['name'];
            $rutaTemporal = $_FILES['foto']['tmp_name'];
            $directorioDestino = '../../../Assets/Uploads/Usuarios/';

            // Validaciones
            $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = strtolower(pathinfo($nombreFoto, PATHINFO_EXTENSION));
            
            if (!in_array($extension, $extensionesPermitidas)) {
                throw new Exception("Solo se permiten imágenes JPG, PNG o GIF");
            }

            if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                throw new Exception("La imagen no debe superar los 2MB");
            }

            // Crear directorio si no existe
            if (!is_dir($directorioDestino)) {
                mkdir($directorioDestino, 0755, true);
            }

            // Generar nombre único y mover el archivo
            $nombreUnico = uniqid('user_') . '.' . $extension;
            $rutaDestino = $directorioDestino . $nombreUnico;
            
            if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
                // Eliminar la foto anterior si existe
                if (!empty($_POST['foto_actual']) && file_exists($_POST['foto_actual'])) {
                    unlink($_POST['foto_actual']);
                }
                $rutaFoto = $rutaDestino;
            } else {
                throw new Exception("No se pudo guardar la foto de perfil");
            }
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
            $fecha_nac,
            $lugar_nac,
            $genero,
            $nacionalidad,
            $direccion,
            $ciudad,
            $departamento,
            $correo,
            $telefono,
            null // Password (opcional)
        );

        // 5. Manejar la respuesta
        if ($respuesta instanceof Exception) {
            $mensaje = ($respuesta->getCode() == 23000) 
                ? 'El correo o número de identificación ya existen' 
                : 'Error al actualizar el usuario: ' . $respuesta->getMessage();
            
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error',
                'mensaje' => $mensaje
            ];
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
            'mensaje' => $e->getMessage()
        ];
    }

    // Redireccionar
    header("Location: ../../Views/Page/Profesional/usuarios_profesional.php");
    exit();
} else {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'titulo' => 'Error',
        'mensaje' => 'Método no permitido'
    ];
    header("Location: ../../Views/Page/Profesional/usuarios_profesional.php");
    exit();
}
?>