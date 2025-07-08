<?php

include_once '../../Models/Profesional/profesional.php';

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
                location.href='../../Views/Page/Profesional/inicio_profesional.php';
            </script>";
        } else {
            echo "<script>
                alert('Error de conexión, intente más tarde.');
                location.href='../../Views/Page/Profesional/inicio_profesional.php';
            </script>";
        }
    } elseif ($respuesta === true) {
        echo "<script>
            alert('Datos actualizados correctamente.');
            location.href='../../Views/Page/Profesional/inicio_profesional.php';
        </script>";
    }
}
?>
