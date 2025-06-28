<?php

include "../../Models/Programa_curricular.php";
include "../../Models/conexioDB.php";

$programa = $_POST['programa'];
$coordinador = $_POST['coordinador'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];

$logica = new Programa_curricular();
$respuesta = $logica->agregar_programa(
    $programa,
    $coordinador,
    $telefono,
    $correo
);

var_dump($respuesta);
// try {
//     if ($respuesta === true) {
        
//         // echo "<script>
//         //     alert('Registro exitoso');
//         //     location.href='../../../Views/Page/profesionalapoyo/prof_apoyo2.html';
//         // </script>";
//     // } else {
//     //     throw new Exception("Error al registrar el programa curricular.");
//  }
// } catch (Exception $e) {

//     echo "Error: " . $e->getMessage();
//     // if ($e->getCode() == 23000) {
//     //     echo "<script>
//     //         alert('El programa curricular ya existe.');
//     //         location.href='../../../Views/Page/profesionalapoyo/prof_apoyo2.html';
//     //     </script>";
//     // } else {
//     //     echo "<script>
//     //         alert('Error de servidor, intente más tarde');
//     //         location.href='../../../Views/Page/profesionalapoyo/prof_apoyo2.html';
//     //     </script>";
//     // }
// }