<?php
require_once __DIR__ . "/../Db/conexioDB.php";
class crear_usuario {

    // Método para registrar un nuevo usuario
    public function registrar($rol, $foto, $nombre, $apellido, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $password) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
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
            // Instanciar la conexión
                $conexion = new connexionDB();
                $conecDB = $conexion->conecDB();

            // Verificar si el correo o número de ID ya existen para otro usuario
            $verificar = $conecDB->prepare("SELECT id FROM Usuario WHERE (Correo_Electronico = ? OR Numero_Identificacion = ?) AND id != ?");
            $verificar->execute([$correo, $numero_id, $id]);
            $existe = $verificar->fetch(PDO::FETCH_ASSOC);

            if ($existe) {
                // Ya existe otro usuario con ese correo o número de identificación
                return new Exception("Correo o número de identificación duplicado", 23000);
            }

            // Construir la consulta SQL
            $sql = "UPDATE Usuario SET 
                    Foto_Perfil = ?, 
                    Nombres = ?, 
                    Apellidos = ?, 
                    Tipo_Identificacion = ?, 
                    Numero_Identificacion = ?, 
                    Fecha_Nacimiento = ?, 
                    Lugar_Nacimiento = ?, 
                    Genero = ?, 
                    Nacionalidad = ?, 
                    Direccion = ?, 
                    Ciudad = ?, 
                    Departamento = ?, 
                    Correo_Electronico = ?, 
                    Telefono = ? 
                    WHERE id = ?";
            
            $params = [
                $foto, $nombre, $apellido, $tipo_id, $numero_id, 
                $fecha_nac, $lugar_nac, $genero, $nacionalidad, 
                $direccion, $ciudad, $departamento, $correo, $telefono, 
                $id
            ];

                // Si se proporciona contraseña, actualizarla también
                if ($password !== null) {
                    $sql = str_replace("WHERE id = ?", "Clave_hash = ?, WHERE id = ?", $sql);
                    array_splice($params, -1, 0, [$password]);
                }

                // Actualizar usuario
                $actualizar = $conecDB->prepare($sql);
                $actualizar->execute($params);

                return true;
                } catch (Exception $e) {
                return $e;
                }
    }

    // Método para desactivar un usuario
    public function cambiarEstadoUsuario($id, $nuevoEstado) {
        try {
            // Instanciar la conexión
                $conexion = new connexionDB();
                $conecDB = $conexion->conecDB();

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
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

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

    // Método para obtener todos los usuarios
    public function obtenerTodosLosUsuarios() {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            

            $consulta = $conecDB->query("
                SELECT 
                u.id,
                u.Nombres,
                u.Apellidos,
                u.Tipo_Identificacion,
                u.Numero_Identificacion,
                CONCAT(u.Nombres, ' ', u.Apellidos) AS Nombre_Completo,
                
                r.Nombre_Rol AS Rol,
                u.Foto_Perfil,
                u.Correo_Electronico,
                CASE 
                    WHEN u.Estado_usuario = 'A' THEN 'Activo'
                    WHEN u.Estado_usuario = 'I' THEN 'Inactivo'
                    ELSE u.Estado_usuario
                END AS Estado
                FROM Usuario u
                LEFT JOIN Rol r ON u.Rol_usuario = r.id
                ORDER BY u.id DESC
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
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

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

    // Método para generar un reporte de usuarios con filtros
    public function consul_usuarios($rol = null, $genero = null, $ciudad = null, $estado = null) {
        try {
            // Instanciar la conexión
        $conexion = new connexionDB();
        $conecDB = $conexion->conecDB();
        
        $sql = "SELECT 
                u.Tipo_Identificacion,
                u.Numero_Identificacion,
                u.Nombres,
                u.Apellidos,
                u.Fecha_Nacimiento,
                u.Lugar_Nacimiento,
                u.Nacionalidad,
                u.Direccion,
                u.Ciudad,
                u.Departamento,
                u.Telefono,
                u.Correo_Electronico,
                u.Genero,
                CASE 
                    WHEN u.Estado_usuario = 'A' THEN 'Activo'
                    WHEN u.Estado_usuario = 'I' THEN 'Inactivo'
                    ELSE u.Estado_usuario
                END AS Estado,
                CASE 
                    WHEN u.Rol_usuario = '1' THEN 'Administrador'
                    WHEN u.Rol_usuario = '2' THEN 'Profesional de apoyo'
                    WHEN u.Rol_usuario = '3' THEN 'Estudiante'
                    ELSE u.Rol_usuario
                END AS Rol
                FROM Usuario u WHERE 1=1";
        
        $params = [];
        
        if (!empty($rol)) {
            $sql .= " AND u.Rol_usuario = ?";
            $params[] = $rol;
        }
        
        if (!empty($genero)) {
            $sql .= " AND u.Genero = ?";
            $params[] = $genero;
        }
        
        if (!empty($ciudad)) {
            $sql .= " AND u.Ciudad = ?";
            $params[] = $ciudad;
        }

        if (!empty($estado)) {
            $sql .= " AND u.Estado_usuario = ?";
            $params[] = $estado;
        }
        
        $sql .= " ORDER BY u.Estado_usuario ASC";
        
        // Verificar si la conexión existe
        if (!isset($conecDB)) {
            throw new Exception("Error: No se pudo establecer conexión con la base de datos");
        }
        
        $consultar = $conecDB->prepare($sql);
        $consultar->execute($params);
        $resultados = $consultar->fetchAll(PDO::FETCH_ASSOC);
        
        // Cerrar la conexión
        $conecDB = null;
        
        return $resultados;
            
        } catch (Exception $e) {
                return $e;
            }
            
        }
    
    }
?>
