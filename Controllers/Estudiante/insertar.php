<?php

include_once "../../Models/estudiante.php";

// Verificar que todos los campos estén presentes
if (
    isset($_POST['nombres'], $_POST['apellidos'], $_POST['tipo_documento'], $_POST['numero_documento'],
           $_POST['lugar_nacimiento'], $_POST['fecha_nacimiento'], $_POST['direccion'], $_POST['ciudad'],
           $_POST['telefono'], $_POST['correo'], $_POST['genero'])
) {
    // Recoger datos del formulario
    $tipo_documento = $_POST['tipo_documento'];
    $numero_documento = $_POST['numero_documento'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $lugar_nacimiento = $_POST['lugar_nacimiento'];
    $genero = $_POST['genero'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    

    // Crear instancia del modelo y llamar método insertar
    $insertar = new estudiante();
    $respuesta = $insertar->Insertar(
        $tipo_documento,
        $numero_documento,
        $nombres,
        $apellidos,
        $fecha_nacimiento,
        $lugar_nacimiento,
        $genero,
        $direccion,
        $ciudad,
        $telefono,
        $correo,
        
    );

    // Verificar resultado de la inserción
    if ($respuesta instanceof Exception) {
        if ($respuesta->getCode() == 23000) {
            echo "<script>
                alert('Los datos ingresados ya existen. Por favor verifica.');
                location.href='../../../views/estudiante/estudiante2.php';
            </script>";
        } else {
            echo "<script>
                alert('Error del servidor. Intenta más tarde.');
                location.href='../../../views/estudiante/estudiante.php';
            </script>";
        }
    } elseif ($respuesta === true) {
        echo "<script>
            alert('Registro exitoso.');
            location.href='../../../views/estudiante/estudiante2.php';
        </script>";
    } else {
        echo "<script>
            alert('Error desconocido al registrar.');
            location.href='../../../views/estudiante/estudiante.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Por favor completa todos los campos obligatorios.');
        location.href='../../../views/estudiante/estudiante.php';
    </script>";
}
?>
