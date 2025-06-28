<?php

include "../../Models/Programa_curricular.php";

$actualizar = new Programa_curricular();
$respuesta = $actualizar->actualizar_programa(
    $_POST['id'],
    $_POST['programa'],
    $_POST['coordinador'],
    $_POST['telefono'],
    $_POST['correo']
);
if ($respuesta instanceof Exception) {
    if ($respuesta->getCode() == 23000) {
        echo "<script>
            alert('Usuario imposible actualizar, ya existe');
            location.href='../Models/Programa_curricular.php';
        </script>";
    } else {
        echo "<script>
            alert('Error de servidor, intente más tarde');
            location.href='../Models/Programa_curricular.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Actualización exitosa');
        location.href='../Models/Programa_curricular.php';
    </script>";
}
?>