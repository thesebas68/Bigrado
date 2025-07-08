<?php
class crear_usuario {

    // Método para registrar un nuevo usuario
    public function registrar($nombre, $apellido, $tipo_documento, $numero_documento, $correo, $contraseña, $rol = null) {
        try {
            include_once __DIR__ . '/../Db/conexioDB.php'; 

            // Encriptar la contraseña
            $hash_contraseña = password_hash($contraseña, PASSWORD_BCRYPT);

            // Preparar sentencia SQL
            $insertar = $conecDB->prepare("INSERT INTO Usuario (Nombres, Apellidos, Tipo_Identificacion, Numero_Identificacion, Correo_Electronico, Clave, Rol_usuario) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            // Ejecutar la consulta
            $insertar->execute([$nombre, $apellido, $tipo_documento, $numero_documento, $correo, $hash_contraseña, $rol]);

            // Cerrar conexión
            $conecDB = null;

            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    // Método para actualizar un usuario existente
    public function actualizar($id, $nombre, $apellido, $correo, $rol = null) {
        try {
            include_once '../../Models/Db/conexioDB.php';

            // Preparar sentencia SQL
            $actualizar = $conecDB->prepare("UPDATE Usuario SET Nombres = ?, Apellidos = ?, Correo_Electronico = ?, Rol_usuario = ? WHERE Id_Usuario = ?");
            
            // Ejecutar la consulta
            $actualizar->execute([$nombre, $apellido, $correo, $rol, $id]);

            // Cerrar conexión
            $conecDB = null;

            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    // Método para obtener los datos de un usuario por su ID
    public function ObtenerDatosUsuario($id_usuario) {
        try {
            include_once '../../Models/Db/conexioDB.php';

            // Preparar y ejecutar consulta
            $consulta = $conecDB->prepare("SELECT * FROM Usuario WHERE Id_Usuario = ?");
            $consulta->execute([$id_usuario]);

            // Obtener los datos
            $datos = $consulta->fetch(PDO::FETCH_ASSOC);

            // Cerrar conexión
            $conecDB = null;

            return $datos;
        } catch (Exception $e) {
            return $e;
        }
    }

    // Método para obtener todos los usuarios
    public function obtenerTodosLosUsuarios() {
    try {
        include_once __DIR__ . '/../Db/conexioDB.php'; 
        $consulta = $conecDB->query("SELECT * FROM Usuario");
        $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $conecDB = null;
        return $resultado;
    } catch (Exception $e) {
        return [];
    }
}


}
?>
