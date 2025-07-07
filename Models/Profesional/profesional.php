<?php
class crear_usuario {

    // Método para registrar un nuevo usuario
    // Recibe los datos del usuario y opcionalmente el rol
    public function registrar($nombre, $apellido,$tipo_documento,$numero_documento, $correo, $contraseña, $rol = null) {
        try {
            include_once '../../Models/Db/conexioDB.php'; 
            // Encriptar la contraseña
            $hash_contraseña = password_hash($contraseña, PASSWORD_BCRYPT);
            $insertar = $conecDB->prepare("INSERT INTO Usuario (Nombres, Apellidos, Tipo_Identificacion, Numero_Identificacion, Correo_Electronico, Clave, Rol_usuario) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insertar->execute([$nombre, $apellido,$tipo_documento,$numero_documento, $correo, $hash_contraseña, $rol]);
            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    // Método para actualizar los datos del usuario
    // Recibe el ID del usuario y los nuevos datos
    public function actualizar($id, $nombre, $apellido, $correo, $rol = null) {
        try {
            include_once '../../Models/Db/conexioDB.php'; 
            $actualizar = $conecDB->prepare("UPDATE Usuario SET Nombres = ?, Apellidos = ?, Correo_Electronico = ?, Rol_usuario = ? WHERE Id_Usuario = ?");
            $actualizar->execute([$nombre, $apellido, $correo, $rol, $id]);
            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }
}
?>
