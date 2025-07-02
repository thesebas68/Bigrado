<?php

// Realiza la actualización de un estudiante en la base de datos
// Este archivo recibe los datos del formulario y llama al método Actualizar de la clase estudiante
include_once "../../Models/Estudiante/estudiante.php";

// Verifica si la solicitud es de tipo POST
// Esto es importante para asegurarse de que los datos se envían correctamente desde el formulario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $nombre_universidad = $_POST['nombre_universidad'];
    $fecha_aval = $_POST['fecha_aval'];
    $numero_acta = $_POST['numero_acta'];
    $secretaria_facultad = $_POST['secretaria_facultad'];
    $documento_nombre = $_FILES['documento']['name'];

    $actualizar = new estudiante_aval_consejo() ;
    $resultado = $actualizar->Actualizar($id, $fecha_inicio, $fecha_fin, $nombre_universidad, $fecha_aval, $numero_acta, $secretaria_facultad, $documento_nombre);

        if ($resultado) {
        echo "<script>
        alert('Aval de consejo actualizado exitosamente.');
        window.location.href = '../../views/Page/estudiante/estudiante3.html';
        </script>";
    } else {
        echo "<script>
        alert('Error al actualizar el programa curricular: " . $resultado . "');
        window.location.href = '../../views/Page/estudiante/estudiante.html';
        </script>";
    }
}
?>