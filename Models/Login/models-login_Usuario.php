<?php

class LoginUsuario {
    

    public function inicio_Sesion($Correo_Electronico) {
    require_once "../../Models/Db/conexioDB.php";
    try {
        $login_user = $conecDB->prepare("SELECT id, Clave_hash, Rol_usuario, Estado_usuario FROM Usuario WHERE Correo_Electronico = ? AND Estado_usuario = 'A'");
        $login_user->execute([$Correo_Electronico]);
        return  $login_user->fetch(PDO::FETCH_ASSOC);
        
        }catch (PDOException $e) {
        throw new Exception("Error al consultar el usuario: " . $e->getMessage());
        }
    }


    public function registro_Usuario($nombres,$apellidos,$Correo_Electronico,$Clave){
        require "../../Models/Db/conexioDB.php";
        try {
            $register_user = $conecDB->prepare("INSERT INTO Usuario (Nombres, Apellidos,Correo_Electronico, Clave_hash,Rol_usuario) VALUES (?,?,?,?,?)");
            $register_user->execute([$nombres,$apellidos,$Correo_Electronico,$Clave,3]);	
            return true ;
        } catch (PDOException $e) {
             // Mensaje genérico para el usuario
            die("Ocurrió un error al realizar la consulta. <br> $e");
        }
    }
    public function consultarUsuarioPorCorreo($correo) {
        require "../../Models/Db/conexioDB.php";
        try {
            $sql = "SELECT * FROM Usuario WHERE Correo_Electronico = ? AND Estado_usuario = 'A'";
            $consultemail = $conecDB->prepare($sql);
            $consultemail->execute([$correo]);
            return $consultemail->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            throw new Exception("Error al consultar el usuario: " . $e->getMessage());
        }
    }





    public function guardarTokenRecuperacion($correo, $token) {
    require "../../Models/Db/conexioDB.php";
    try {
        $sql = "UPDATE Usuario SET token_recuperacion = ? WHERE Correo_Electronico = ? And ";
        $correoRecupe = $conecDB->prepare($sql);
        return $correoRecupe->execute([$token, $correo]);
    } catch (PDOException $e) {
        throw new Exception("Error al guardar el token: " . $e->getMessage());
    }
}

}

?>