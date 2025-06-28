<?php

class LoginUsuario {
    

    public function inicio_Sesion($Correo_Electronico, $Clave) {
        require_once "conexioDB.php";
        try {
            $login_user = $conecDB->prepare("SELECT * FROM Usuario WHERE Correo_Electronico = ? AND Clave = ? AND Estado_usuario = 'A'");
            $login_user->execute([$Correo_Electronico, $Clave]);	
            $lista = $login_user -> fetchAll(PDO::FETCH_NUM); 
            return $lista;
        } catch (PDOException $e) {
            // error_log("[" . date("Y-m-d H:i:s") . "] Error de consulta: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . "/../logs/errores_db.log");
            // Mensaje genérico para el usuario
            die("Ocurrió un error al realizar la consulta. <br> $e");
            
        }
    }

    public function registro_Usuario($nombres,$apellidos,$Correo_Electronico,$Clave){
        require "conexioDB.php";
        try {
            $register_user = $conecDB->prepare("INSERT INTO Usuario (
    Nombres, Apellidos,Correo_Electronico, Clave, Estado_usuario,
    Rol_usuario)
VALUES (?,?,?,?,?,?)");
            $register_user->execute([$nombres,$apellidos,$Correo_Electronico,$Clave]);	
            $lista = $register_user -> fetchAll(PDO::FETCH_NUM); 
            return $lista;
        } catch (PDOException $e) {
             // Mensaje genérico para el usuario
            die("Ocurrió un error al realizar la consulta. <br> $e");
        }
    }


}

?>