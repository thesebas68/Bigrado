<?php

// Realiza la actualización de un estudiante en la base de datos
// Este archivo recibe los datos del formulario y llama al método Actualizar de la clase estudiante
include_once "../../Models/Estudiante/estudiante.php";

// Verifica si la solicitud es de tipo POST
// Esto es importante para asegurarse de que los datos se envían correctamente desde el formulario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $programa = $_POST['programa'];
    $sede = $_POST['sede'];
    $facultad = $_POST['facultad'];
    $papa = $_POST['papa'];
    $coordinador = $_POST['coordinador'];
    $telefono_coordinador = $_POST['telefono_coordinador'];
    $correo_coordinador = $_POST['correo_coordinador'];

    $actualizar = new estudiante_programa_curricular();
    $respuesta = $actualizar->Actualizar($id, $programa, $sede, $facultad, $papa, $coordinador, $telefono_coordinador, $correo_coordinador);

    if ($respuesta) {
        echo "<script>
        alert('Programa curricular actualizado exitosamente.');
        window.location.href = '../../views/Page/estudiante/estudiante2.html';
        </script>";
    } else {
        echo "<script>
        alert('Error al actualizar el programa curricular: " . $respuesta . "');
        window.location.href = '../../views/Page/estudiante/estudiante2.html';
        </script>";
    }
}



?>