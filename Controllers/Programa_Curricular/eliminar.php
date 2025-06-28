<?php

include "../../Models/Programa_curricular.php";

$eliminar = new Programa_curricular();
$respuesta = $eliminar->eliminar_programa($_POST['id']);

if ($respuesta instanceof Exception) {
    echo "<script>
        alert('Error al eliminar el programa curricular');
        location.href='../Models/Programa_curricular.php';
    </script>";
} else {
    echo "<script>
        alert('Programa curricular eliminado exitosamente');
        location.href='../Models/Programa_curricular.php';
    </script>";
}

?>