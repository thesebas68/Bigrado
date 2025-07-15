<?php
require_once "../../Models/Db/conexioDB.php";
class LoginUsuario {
    

    public function inicio_Sesion($Correo_Electronico) {
            
        try {

            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar la consulta para obtener el usuario
            $login_user = $conecDB->prepare("SELECT id, Clave_hash, Rol_usuario, Estado_usuario, Nombres, Apellidos 
                                    FROM Usuario 
                                    WHERE Correo_Electronico = ? AND Estado_usuario = 'A'");
            $login_user->execute([$Correo_Electronico]);
            return  $login_user->fetch(PDO::FETCH_ASSOC);
            
            }catch (PDOException $e) {
            throw new Exception("Error al consultar el usuario: " . $e->getMessage());
            }
    }


    public function registro_Usuario($nombres,$apellidos,$Correo_Electronico,$Clave){
        
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar la consulta para obtener el usuario
            $register_user = $conecDB->prepare("INSERT INTO Usuario (Nombres, Apellidos,Correo_Electronico, Clave_hash,Rol_usuario) VALUES (?,?,?,?,?)");
            $register_user->execute([$nombres,$apellidos,$Correo_Electronico,$Clave,3]);	
            return true ;
        } catch (PDOException $e) {
             // Mensaje genérico para el usuario
            die("Ocurrió un error al realizar la consulta. <br> $e");
        }
    }
    public function consultarUsuarioPorCorreo($correo) {
        
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar la consulta para obtener el usuario
            $sql = "SELECT * FROM Usuario WHERE Correo_Electronico = ? AND Estado_usuario = 'A'";
            $consultemail = $conecDB->prepare($sql);
            $consultemail->execute([$correo]);
            return $consultemail->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            throw new Exception("Error al consultar el usuario: " . $e->getMessage());
        }
    }



    // Para guardar el token de restablecimiento de contraseña
    
    public function guardarTokenRecuperacion($correo, $token) {
        
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar la consulta para obtener el usuario
            $sql = "UPDATE Usuario 
                    SET token_recuperacion = ?, 
                        token_expiracion = DATE_ADD(NOW(), INTERVAL 1 HOUR)
                    WHERE Correo_Electronico = ? AND Estado_usuario = 'A'";
            $correoRecupe = $conecDB->prepare($sql);
            return $correoRecupe->execute([$token, $correo]);
        } catch (PDOException $e) {
            throw new Exception("Error al guardar el token: " . $e->getMessage());
        }
    }

    public function verificarToken($token) {
        
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar la consulta para obtener el usuario
            $sql = "SELECT id, Correo_Electronico 
                    FROM Usuario 
                    WHERE token_recuperacion = ? 
                    AND token_expiracion > NOW()
                    AND Estado_usuario = 'A'";
            $stmt = $conecDB->prepare($sql);
            $stmt->execute([$token]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error al verificar el token: " . $e->getMessage());
        }
    }

    public function actualizarContraseña($correo, $nuevaClave) {
        
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar la consulta para obtener el usuario
            $sql = "UPDATE Usuario 
                    SET Clave_hash = ?, 
                        token_recuperacion = NULL,
                        token_expiracion = NULL
                    WHERE Correo_Electronico = ?
                    AND Estado_usuario = 'A'";
            $stmt = $conecDB->prepare($sql);
            return $stmt->execute([$nuevaClave, $correo]);
        } catch (PDOException $e) {
            throw new Exception("Error al actualizar la contraseña: " . $e->getMessage());
        }
    }


}

?>