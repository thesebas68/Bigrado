<?php

include_once "../../Models/Estudiante/estudiante.php";

$registrar = new estudiante_personal();
$respuesta = $registrar->Insertar(
    $_POST['nombres'],
    $_POST['apellidos'],
    $_POST['tipo_documento'],
    $_POST['numero_identificacion'],
    $_POST['lugar_nacimiento'],
    $_POST['fecha_nacimiento'],
    $_POST['direccion'],
    $_POST['ciudad'],
    $_POST['telefono'],
    $_POST['correo_electronico'],
    $_POST['genero']
);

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
