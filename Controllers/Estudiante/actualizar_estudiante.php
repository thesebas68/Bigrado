<?php

// Realiza la actualización de un estudiante en la base de datos
// Este archivo recibe los datos del formulario y llama al método Actualizar de la clase estudiante
include_once "../../Models/Estudiante/estudiante.php";

// Verifica si la solicitud es de tipo POST
// Esto es importante para asegurarse de que los datos se envían correctamente desde el formulario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $tipo_documento = $_POST['tipo_documento'];
    $numero_identificacion = $_POST['numero_identificacion'];
    $lugar_nacimiento = $_POST['lugar_nacimiento'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $telefono = $_POST['telefono'];
    $correo_electronico = $_POST['correo_electronico'];
    $genero = $_POST['genero'];

    // Crea una instancia de la clase estudiante y llama al método Actualizar
    // Pasa los datos obtenidos del formulario como parámetros al método Actualizar

    $estudiante = new estudiante_personal();
    $resultado = $estudiante->Actualizar($id, $nombres, $apellidos, $tipo_documento, $numero_identificacion, $lugar_nacimiento, $fecha_nacimiento, $direccion, $ciudad, $telefono, $correo_electronico, $genero);

    if ($resultado) {
        echo "<script>
        alert('Estudiante actualizado exitosamente.');
        window.location.href = '../View/estudiante2.html';
        </script>";
    } else {
        echo "<script>
        alert('Error al actualizar estudiante: " . $resultado . "');
        window.location.href = '../View/estudiante.html';
        </script>";
    }
}
else {
    echo "<script>
    alert('Método de solicitud no permitido.');
    window.location.href = '../View/estudiante.html';
    </script>";
}
?>