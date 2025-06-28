<?php

include "../../Models/Programa_curricular.php";

$registrar = new Programa_curricular();
$respuesta = $registrar->agregar_programa(    $_POST['programa'],    $_POST['coordinador'],    $_POST['telefono'],    $_POST['correo']
);

if ($respuesta instanceof Exception) {
    if ($respuesta->getCode() == 23000) {
        echo "<script>
            alert('El programa curricular ya existe.');
            location.href='../../../Views/Page/profesionalapoyo/prof_apoyo2.html';
        </script>";
    } else {
        echo "<script>
            alert('Error de servidor, intente más tarde');
            location.href='../../../Views/Page/profesionalapoyo/prof_apoyo2.html';
        </script>";
    }
} elseif ($respuesta === true) {
    echo "<script>
        alert('Registro exitoso');
        location.href='../../../Views/Page/profesionalapoyo/prof_apoyo2.html';
    </script>";
} else {
    echo "<script>
        alert('Error desconocido');
        location.href='../../../Views/Page/profesionalapoyo/prof_apoyo2.html';
    </script>";
}

?>
