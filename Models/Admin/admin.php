<?php
class crear_usuario {

    // Método para registrar un nuevo usuario
    public function registrar($nombre, $apellido, $tipo_documento, $numero_documento, $correo, $contraseña, $rol = null) {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";

            // Encriptar la contraseña
            $hash_contraseña = password_hash($contraseña, PASSWORD_BCRYPT);

            // Preparar sentencia SQL
            $insertar = $conecDB->prepare("INSERT INTO Usuario (Nombres, Apellidos, Tipo_Identificacion, Numero_Identificacion, Correo_Electronico,  Clave_hash, Rol_usuario) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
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
        require_once __DIR__ . "/../Db/conexioDB.php";

        // Verificar si el correo ya existe para otro usuario
        $verificar = $conecDB->prepare("SELECT id_Usuario FROM Usuario WHERE Correo_Electronico = ? AND id_Usuario != ?");
        $verificar->execute([$correo, $id]);
        $existe = $verificar->fetch(PDO::FETCH_ASSOC);

        if ($existe) {
            // Ya existe otro usuario con ese correo
            return new Exception("Correo duplicado", 23000);
        }

        // Actualizar usuario
        $actualizar = $conecDB->prepare("UPDATE Usuario SET Nombres = ?, Apellidos = ?, Correo_Electronico = ?, Rol_usuario = ? WHERE id_Usuario = ?");
        $actualizar->execute([$nombre, $apellido, $correo, $rol, $id]);

        $conecDB = null;
        return true;
    } catch (Exception $e) {
        return $e;
    }
}

// Método para desactivar un usuario
public function desactivarUsuario($id_usuario) {
    try {
        include_once __DIR__ . '/../Db/conexioDB.php';

        $consulta = $conecDB->prepare("UPDATE Usuario SET Estado_usuario = 'I' WHERE id_Usuario = ?");
        $consulta->execute([$id_usuario]);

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

        $consulta = $conecDB->query("
            SELECT u.*, r.Nombre_Rol 
            FROM Usuario u
            LEFT JOIN Rol r ON u.Rol_usuario = r.id
        ");

        $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $conecDB = null;
        return $resultado;
    } catch (Exception $e) {
        return [];
    }
}

}
?>
