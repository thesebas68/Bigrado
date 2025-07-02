<?php
include_once "../../Models/Estudiante/estudiante.php";

$registrar =new estudiante_emergencia();

$respuesta = $registrar->Insertar(
    $_POST['nombre_contacto'],
    $_POST['telefono_contacto'],
    $_POST['relacion_contacto'],
    $_POST['direccion_contacto'],
    $_POST['correo_contacto'],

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
