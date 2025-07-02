<?php

// Realiza la actualización de un estudiante en la base de datos
// Este archivo recibe los datos del formulario y llama al método Actualizar de la clase estudiante
include_once "../../Models/Estudiante/estudiante.php";

// Verifica si la solicitud es de tipo POST
// Esto es importante para asegurarse de que los datos se envían correctamente desde el formulario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre_contacto = $_POST['nombre_contacto'];
    $telefono_contacto = $_POST['telefono_contacto'];
    $parentesco = $_POST['parentesco'];
    $direccion_contacto = $_POST['direccion_contacto'];
    $correo_contacto = $_POST['correo_contacto'];

    $actualizar = new estudiante_emergencia();
    $respuesta = $actualizar->Actualizar($id, $nombre_contacto, $telefono_contacto, $parentesco, $direccion_contacto, $correo_contacto);

    if ($respuesta) {
        echo "<script>
        alert('Contacto de emergencia actualizado exitosamente.');
        window.location.href = '../../views/Page/estudiante/estudiante2.html';
        </script>";
    } else {
        echo "<script>
        alert('Error al actualizar el contacto de emergencia: " . $respuesta . "');
        window.location.href = '../../views/Page/estudiante/estudiante2.html';
        </script>";
    }
}
?>