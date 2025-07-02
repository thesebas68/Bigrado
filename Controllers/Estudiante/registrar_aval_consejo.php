<?php

include_once "../../Models/Estudiante/estudiante.php";

if (
    isset($_POST['fecha_inicio'], $_POST['fecha_fin'], $_POST['nombre_universidad'],
          $_POST['fecha_aval'], $_POST['numero_acta'], $_POST['secretaria_facultad'], $_FILES['documento'])
) {

    // Obtener datos del formulario
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $nombre_universidad = $_POST['nombre_universidad'];
    $fecha_aval = $_POST['fecha_aval'];
    $numero_acta = $_POST['numero_acta'];
    $secretaria_facultad = $_POST['secretaria_facultad'];

    // Manejo de archivo
    $documento_nombre = $_FILES['documento']['name'];
    $documento_tmp = $_FILES['documento']['tmp_name'];
    $ruta_destino = "../../Documentos/" . $documento_nombre;

    if (move_uploaded_file($documento_tmp, $ruta_destino)) {
        // Insertar datos
        $estudiante3 = new estudiante_aval_consejo();
        $respuesta = $estudiante3->Insertar(
            $fecha_inicio,
            $fecha_fin,
            $nombre_universidad,
            $fecha_aval,
            $numero_acta,
            $secretaria_facultad,
            $ruta_destino
        );

        if ($respuesta instanceof Exception) {
            if ($respuesta->getCode() == 23000) {
                echo "<script>alert('Los datos ya existen.'); location.href='../../Views/Page/estudiante/estudiante3.html';</script>";
            } else {
                echo "<script>alert('Error del servidor: {$respuesta->getMessage()}'); location.href='../../Views/Page/estudiante/estudiante.html';</script>";
            }
        } elseif ($respuesta === true) {
            echo "<script>alert('Registro exitoso.'); location.href='../../Views/Page/estudiante/estudiante3.html';</script>";
        } else {
            echo "<script>alert('Error desconocido.'); location.href='../../Views/Page/estudiante/estudiante.html';</script>";
        }
    } else {
        echo "<script>alert('Error al subir el archivo.'); location.href='../../Views/Page/estudiante/estudiante3.html';</script>";
    }
} else {
    echo "<script>alert('Completa todos los campos.'); location.href='../../Views/Page/estudiante/estudiante3.html';</script>";
}

?>
