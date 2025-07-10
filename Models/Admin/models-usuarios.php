<?php
class crear_usuario {

    // Método para registrar un nuevo usuario
    public function registrar($rol, $foto, $nombre, $apellido, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $password) {
    try {
        require_once __DIR__ . "/../Db/conexioDB.php";

        // Encriptar la contraseña
        $hash_contraseña = password_hash($password, PASSWORD_BCRYPT);

        // Preparar sentencia SQL con nombres de columnas explícitos
        $sql = "INSERT INTO Usuario (
            Rol_usuario, Foto_Perfil, Nombres, Apellidos, 
            Tipo_Identificacion, Numero_Identificacion, 
            Fecha_Nacimiento, Lugar_Nacimiento, Genero, 
            Nacionalidad, Direccion, Ciudad, Departamento, 
            Correo_Electronico, Telefono, Clave_hash
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $insertar = $conecDB->prepare($sql);
        
        // Ejecutar la consulta con todos los parámetros
        $resultado = $insertar->execute([
            $rol, $foto, $nombre, $apellido, 
            $tipo_id, $numero_id, 
            $fecha_nac, $lugar_nac, $genero, 
            $nacionalidad, $direccion, $ciudad, $departamento, 
            $correo, $telefono, $hash_contraseña
        ]);

        // Verificar si se insertó correctamente
        if ($resultado && $insertar->rowCount() > 0) {
            return true;
        } else {
            // Obtener información del error si hay alguno
            $errorInfo = $insertar->errorInfo();
            throw new Exception("Error al registrar: " . $errorInfo[2]);
        }
    } catch (Exception $e) {
        // Registrar el error en logs
        error_log("Error en registrar(): " . $e->getMessage());
        throw $e; // Relanzar la excepción para manejarla en el controlador
    }
}


    // Método para actualizar un usuario existente
public function editar($id, $foto, $nombre, $apellido, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $password) {
    try {
        require_once __DIR__ . "/../Db/conexioDB.php";

        // Verificar si el correo ya existe para otro usuario
        $verificar = $conecDB->prepare("SELECT id FROM Usuario WHERE Correo_Electronico = ? AND id != ?");
        $verificar->execute([$correo, $id]);
        $existe = $verificar->fetch(PDO::FETCH_ASSOC);

        if ($existe) {
            // Ya existe otro usuario con ese correo
            return new Exception("Correo duplicado", 23000);
        }

        // Actualizar usuario
        $actualizar = $conecDB->prepare("UPDATE Usuario SET Rol_usuario = ?, Foto_Perfil = ?, Nombres = ?, Apellidos = ?, Tipo_Identificacion = ?, Numero_Identificacion = ?, Fecha_Nacimiento = ?, Lugar_Nacimiento = ?, Genero = ?, Nacionalidad = ?, Direccion = ?, Ciudad = ?, Departamento = ?, Correo_Electronico = ?, Telefono = ?, Clave_hash = ? WHERE id = ?");
        $actualizar->execute([$id, $foto, $nombre, $apellido, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $password]);

        $conecDB = null;
        return true;
    } catch (Exception $e) {
        return $e;
    }
}

// Método para desactivar un usuario
public function cambiarEstadoUsuario($id, $nuevoEstado) {
    try {
        include_once __DIR__ . '/../Db/conexioDB.php';

        $consulta = $conecDB->prepare("UPDATE Usuario SET Estado_usuario = ? WHERE id = ?");
        $consulta->execute([$nuevoEstado, $id]);

        $conecDB = null;
        return true;
    } catch (Exception $e) {
        return $e;
    }
}



    // Método para obtener los datos de un usuario por su ID
    public function ConsultaEspecifica($id) {
        try {
            include_once '../../Models/Db/conexioDB.php';

            // Preparar y ejecutar consulta
            $consulta = $conecDB->prepare("SELECT * FROM Usuario WHERE id = ?");
            $consulta->execute([$id]);

            // Obtener los datos
            $datos = $consulta->fetch(PDO::FETCH_ASSOC);

            // Cerrar conexión
            $conecDB = null;

            return $datos;
        } catch (Exception $e) {
            return $e;
        }
    }

    // // Método para obtener todos los usuarios
    // public function consultar() {
    // try {
    //     include_once __DIR__ . '/../Db/conexioDB.php';

    //     $consulta = $conecDB->query("
    //         SELECT u.*, r.Nombre_Rol 
    //         FROM Usuario u
    //         LEFT JOIN Rol r ON u.Rol_usuario = r.id
    //     ");

    //     $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
    //     $conecDB = null;
    //     return $resultado;
    // } catch (Exception $e) {
    //     return [];
    // }
    // }

    // Método para obtener los datos de un usuario por su ID
    public function ObtenerDatosUsuario($id_usuario) {
        try {
            include_once '../../Models/Db/conexioDB.php';

            // Preparar y ejecutar consulta
            $consulta = $conecDB->prepare("SELECT * FROM Usuario WHERE id = ?");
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
                SELECT u.*, r.Nombre_Rol,u.Tipo_Identificacion, u.Numero_Identificacion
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

    // Método para eliminar un usuario
    public function eliminarUsuario($id) {
        try {
            include_once __DIR__ . '/../Db/conexioDB.php';

            // Preparar y ejecutar consulta de eliminación
            $consulta = $conecDB->prepare("DELETE FROM Usuario WHERE id = ?");
            $resultado = $consulta->execute([$id]);

            // Cerrar conexión
            $conecDB = null;

            return $resultado;
        } catch (Exception $e) {
            return $e;
        }
    }
}
?>
