<?php

include_once "../../Models/Estudiante/estudiante.php";

// Validar existencia de los campos

$registrar = new estudiante_programa_curricular();

$respuesta = $registrar->Insertar(
    $_POST["programa"],
    $_POST["sede"],
    $_POST["facultad"],
    $_POST["papa"],
    $_POST["coordinador"],
    $_POST["telefono_coordinador"],
    $_POST["correo_coordinador"]
);

    // Validar resultado
    if($respuesta instanceof Exception){
        if($respuesta->getCode() == 23000){
            echo "<script>
                    alert('El usuario ya existe, verifique cédula o correo electrónico');
                    location.href='../../views/Page/estudiante/estudiante2.html';
            </script>";
        }
        else{
            echo "<script>
                    alert('Error de conexión, intente más tarde');
                    location.href='../../views/Page/estudiante/estudiante.html';
            </script>";
        }
    }
    else if($respuesta == true){
        echo "<script>
                    alert('Registro exitoso, datos registrados correctamente');
                    location.href='../../views/Page/estudiante/estudiante2.html';
            </script>";
    }

?>