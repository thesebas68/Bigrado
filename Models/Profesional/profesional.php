<?php
class crear_usuario {
    public function registrar($nombre, $apellido, $correo, $contraseña, $rol = null) {
        try {
            include_once '../../Models/Db/conexioDB.php'; 
            // Encriptar la contraseña
            $hash_contraseña = password_hash($contraseña, PASSWORD_BCRYPT);
            $insertar = $conecDB->prepare("INSERT INTO Usuario (Nombres, Apellidos, Correo_Electronico, Clave, Rol_usuario,) VALUES (?, ?, ?, ?, ?, ?)");
            $insertar->execute([$nombre, $apellido, $correo, $hash_contraseña, $rol,]);
            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }
}
?>
