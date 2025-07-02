<?php

include_once "../../Models/Estudiante/estudiante.php";

$registrar = new estudiante_modalidad();
$respuesta = $registrar->Insertar(
    $_POST['modalidad'],
    $_POST['prorroga'], 
    $_POST['fecha_inicio'], 
    $_POST['fecha_fin'], 
    $_POST['duracion_meses'], 
    $_POST['credito_cursar']
); //creamos un objeto de la clase estudiante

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

