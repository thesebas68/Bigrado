<?php

class estudiante {
    public function Insertar($nombres, $apellidos, $tipo_documento, $numero_documento, $lugar_nacimiento, $fecha_nacimiento, $direccion, $ciudad, $telefono, $correo, $genero) {
        try {
            include_once "conexioDB.php"; // Asegúrate de que la conexión a la base de datos esté incluida
            $insertar = $conecDB->prepare("INSERT INTO Usuario (Tipo_Identificacion,Numero_Identificacion,Nombres,Apellidos,Fecha_Nacimiento,Lugar_Nacimiento,Genero,Direccion,Ciudad,Telefono,Correo_Electronico) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)");
            $insertar->execute([$tipo_documento, $numero_documento,$nombres, $apellidos,$fecha_nacimiento,  $lugar_nacimiento,$genero,  $direccion, $ciudad, $telefono, $correo]);
            $conecDB = null; // Cerramos la conexión a la base de datos
            return true; // Retornamos true si la inserción fue exitosa
        }
        catch(Exception $e){
            return $e;

        }
        
    }
}

?>