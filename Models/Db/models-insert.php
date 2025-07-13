<?php

require_once './models-conexionDB.php';
class LoginUsuario {
    
    public function insertar($Nombre, $Apellido, $Fecha) {
        try {
            // Instanciar la conexión
            $conexion = new Models_conexionDB();
            $conecDB = $conexion->conecDB();
            
            // Preparar y ejecutar la consulta
            $insertar_db = $conecDB->prepare("INSERT INTO pruebas 
                                            (nombre, apellidos, fecha) 
                                            VALUES (?, ?, ?)");
            // Pasar los parámetros correctos al execute
            $resultado = $insertar_db->execute([$Nombre, $Apellido, $Fecha]);
            
            // Para inserciones, no necesitas fetch, solo retorna true si fue exitoso
            return $resultado;
            
        } catch (PDOException $e) {
            throw new Exception("Error al insertar datos: " . $e->getMessage());
        }
    }
}
?>