<?php

require_once __DIR__ . "/../Db/conexioDB.php";

class crear_postulaciones {

    // Método para registrar una nueva postulación
    public function registrar($nombre, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $nombre_emergencia, $parentesco, $telefono_emergencia, $id_Universidad_Convenio, $id_Programa_Curricular) {
        try {
            // Conexión a la BD
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            // Iniciar transacción
            $conecDB->beginTransaction();

            // 1. Insertar en tabla Usuario - CORREGIDA LA CONSULTA
            $sql_usuario = "INSERT INTO Usuario (Tipo_Identificacion, Numero_Identificacion, Nombres, Fecha_Nacimiento, Lugar_Nacimiento, Nacionalidad, Direccion, Ciudad, Departamento, Correo_Electronico, Telefono, Genero)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_usuario = $conecDB->prepare($sql_usuario);
            $stmt_usuario->execute([$tipo_id, $numero_id, $nombre, $fecha_nac, $lugar_nac, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $genero]);

            // Obtener el ID del usuario insertado
            $id_usuario = $conecDB->lastInsertId();

            // 2. Insertar en tabla Inscripcion
            $sql_inscripcion = "INSERT INTO Inscripcion (id_Usuario, id_Universidad_Convenio, id_Programa_Curricular, Nombre_Persona_Emergencia, Parentesco, Telefono)
                                VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_inscripcion = $conecDB->prepare($sql_inscripcion);
            $stmt_inscripcion->execute([$id_usuario, $id_Universidad_Convenio, $id_Programa_Curricular, $nombre_emergencia, $parentesco, $telefono_emergencia]);

            // Confirmar transacción
            $conecDB->commit();
            return true;

        } catch (PDOException $e) {
            // Rollback en caso de error
            if (isset($conecDB)) {
                $conecDB->rollback();
            }
            error_log("Error al registrar postulación: " . $e->getMessage());
            return false;
        }
    }

    public function mostrar_postulaciones() {
    try {
        $conexion = new connexionDB();
        $conecDB = $conexion->conecDB();

        $sql = "
            SELECT 
                u.id AS id_Usuario,
                u.Nombres AS Estudiante,
                u.Tipo_Identificacion AS tipo_id,
                u.Numero_Identificacion AS Identificacion,                
                u.Fecha_Nacimiento AS fecha_nac,
                u.Lugar_Nacimiento AS lugar_nac,
                u.Nacionalidad AS nacionalidad,
                u.Direccion AS direccion,
                u.Ciudad AS ciudad,
                u.Departamento AS departamento,
                u.Correo_Electronico AS correo,
                u.Telefono AS telefono,
                u.Genero AS genero,

                i.Nombre_Persona_Emergencia AS nombre_emergencia,
                i.Parentesco AS parentesco,
                i.Telefono AS telefono_emergencia,

                c.Nombre_Convenio AS Convocatoria,
                p.Nombre_Programa_Curricular AS Programa_Curricular,
                i.Estado_Inscripcion
            FROM Inscripcion i
            LEFT JOIN Usuario u 
                ON i.id_usuario = u.id
            LEFT JOIN Universidad_Convenio c 
                ON i.id_universidad_convenio = c.id_convenio
            LEFT JOIN Programa_Curricular p 
                ON i.id_programa_curricular = p.id_programa_curricular
            ORDER BY u.Nombres ASC
        ";

        $stmt = $conecDB->query($sql);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $conecDB = null;
        return $resultado;

    } catch (PDOException $e) {
        error_log("Error al mostrar postulaciones: " . $e->getMessage());
        return [];
    }
}

public function mostrar_postulaciones_por_usuario($id_usuario) {
    try {
        $conexion = new connexionDB();
        $conecDB = $conexion->conecDB();

        $sql = "
            SELECT 
                    u.id AS id_Usuario,
                    u.Tipo_Identificacion AS tipo_id,
                    u.Numero_Identificacion AS Identificacion,
                    u.Nombres,
                    u.Apellidos,
                    u.Fecha_Nacimiento AS fecha_nac,
                    u.Lugar_Nacimiento AS lugar_nac,
                    u.Nacionalidad AS nacionalidad,
                    u.Direccion AS direccion,
                    u.Ciudad AS ciudad,
                    u.Departamento AS departamento,
                    u.Telefono AS telefono,
                    u.Correo_Electronico AS correo,
                    u.Genero AS genero,

                    i.id AS id_Inscripcion,
                    i.Nombre_Persona_Emergencia AS nombre_emergencia,
                    i.Parentesco AS parentesco,
                    i.Telefono AS telefono_emergencia,

                    pc.Nombre_Programa_Curricular AS Programa_Curricular,
                    uc.Nombre_Universidad AS Convocatoria

                FROM Inscripcion i
                INNER JOIN Usuario u 
                    ON i.id_Usuario = u.id
                INNER JOIN Programa_Curricular pc 
                    ON i.id_Programa_Curricular = pc.id_Programa_Curricular
                INNER JOIN Universidad_Convenio uc 
                    ON i.id_Universidad_Convenio = uc.id_convenio
                WHERE i.id_Usuario = :id_usuario
                ORDER BY i.fecha_creacion DESC
        ";

        $stmt = $conecDB->prepare($sql);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conecDB = null;
        return $resultado;

    } catch (PDOException $e) {
        error_log("Error al mostrar postulaciones por usuario: " . $e->getMessage());
        return [];
    }
}

   public function actualizar_postulacion(
    $id,
    $nombre,
    $tipo_id,
    $numero_id,
    $fecha_nac,
    $lugar_nac,
    $genero,
    $nacionalidad,
    $direccion,
    $ciudad,
    $departamento,
    $correo,
    $telefono,
    $nombre_emergencia,
    $parentesco,
    $telefono_emergencia,
    $id_Universidad_Convenio,
    $id_Programa_Curricular,
    $usuario_actualizacion = null
) {
    try {
        $conexion = new connexionDB();
        $conecDB = $conexion->conecDB();

        $conecDB->beginTransaction();

        // 1. Actualizar datos del usuario
        $sql_usuario = "UPDATE Usuario 
                        SET Tipo_Identificacion = ?, 
                            Numero_Identificacion = ?, 
                            Nombres = ?, 
                            Fecha_Nacimiento = ?, 
                            Lugar_Nacimiento = ?, 
                            Nacionalidad = ?, 
                            Direccion = ?, 
                            Ciudad = ?, 
                            Departamento = ?, 
                            Correo_Electronico = ?, 
                            Telefono = ?, 
                            Genero = ?,
                            Usuario_Actualizacion = ?,
                            fecha_actualizacion = NOW()
                        WHERE id = ?";
        $stmt_usuario = $conecDB->prepare($sql_usuario);
        $stmt_usuario->execute([
            $tipo_id,
            $numero_id,
            $nombre,
            $fecha_nac,
            $lugar_nac,
            $nacionalidad,
            $direccion,
            $ciudad,
            $departamento,
            $correo,
            $telefono,
            $genero,
            $usuario_actualizacion,
            $id
        ]);

        // 2. Actualizar datos de inscripción
        $sql_inscripcion = "UPDATE Inscripcion 
                            SET id_Universidad_Convenio = ?, 
                                id_Programa_Curricular = ?, 
                                Nombre_Persona_Emergencia = ?, 
                                Parentesco = ?, 
                                Telefono = ?
                            WHERE id_Usuario = ?";
        $stmt_inscripcion = $conecDB->prepare($sql_inscripcion);
        $stmt_inscripcion->execute([
            $id_Universidad_Convenio,
            $id_Programa_Curricular,
            $nombre_emergencia,
            $parentesco,
            $telefono_emergencia,
            $id
        ]);

        // Documentos comentados por ahora
        /*
        if (!empty($documentos_postulacion)) {
            $sql_doc = "UPDATE Documentos_Postulacion 
                        SET Ruta_Archivo = ?, 
                            Fecha_Actualizacion = NOW()
                        WHERE id_Usuario = ?";
            $stmt_doc = $conecDB->prepare($sql_doc);
            $stmt_doc->execute([
                $documentos_postulacion,
                $id
            ]);
        }
        */

        $conecDB->commit();
        return true;

    } catch (PDOException $e) {
        if (isset($conecDB)) {
            $conecDB->rollback();
        }
        error_log("Error al editar postulación: " . $e->getMessage());
        return false;
    }
}

    // Método para cambiar el estado de una postulación
    public function cambiarEstadoPostulacion($id, $nuevoEstado, $observaciones = null, $conecDB = null) {
        try {
            // Si no se proporciona una conexión, crear una nueva
            $conexionCreada = false;
            if ($conecDB === null) {
                $conexion = new connexionDB();
                $conecDB = $conexion->conecDB();
                $conexionCreada = true;
            }

            // Preparar y ejecutar la consulta de actualización
            $consulta = $conecDB->prepare("UPDATE Inscripcion SET estado_inscripcion = ?, observaciones = ? WHERE id_Usuario = ?");
            $resultado = $consulta->execute([$nuevoEstado, $observaciones, $id]);

            // Cerrar la conexión si fue creada en este método
            if ($conexionCreada) {
                $conecDB = null;
            }

            return $resultado;
        } catch (Exception $e) {
            return $e;
        }
    }

    
    // Método para eliminar una postulación
    public function eliminar_postulacion($id) {
        try {
            // Conexión a la BD
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
    
            // Preparar y ejecutar consulta de eliminación
            $consulta = $conecDB->prepare("DELETE FROM Inscripcion WHERE id_Usuario = ?");
            $resultado = $consulta->execute([$id]);
    
            // Cerrar conexión
            $conecDB = null;
    
            return $resultado;
        } catch (Exception $e) {
            return $e;
        }
    }

    // Método para generar un reporte de postulaciones
    public function generar_reporte_postulaciones() {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
    
            $consulta = $conecDB->query("SELECT * FROM Inscripcion");
            $postulaciones = $consulta->fetchAll(PDO::FETCH_ASSOC);
    
            $conecDB = null;
    
            return $postulaciones;
        } catch (Exception $e) {
            return $e;
        }
    }

    // Método para obtener los detalles de una postulación específica
    public function obtener_detalles_postulacion($id) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
    
            $consulta = $conecDB->prepare("SELECT * FROM Inscripcion WHERE id_Usuario = ?");
            $consulta->execute([$id]);
            $postulacion = $consulta->fetch(PDO::FETCH_ASSOC);
    
            $conecDB = null;
    
            return $postulacion;
        } catch (Exception $e) {
            return $e;
        }
    }

    // metodo para generar un reporte de postulaciones por usuario
    public function generar_reporte_postulaciones_por_usuario($id_usuario) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
    
            $consulta = $conecDB->prepare("SELECT * FROM Inscripcion WHERE id_Usuario = ?");
            $consulta->execute([$id_usuario]);
            $postulaciones = $consulta->fetchAll(PDO::FETCH_ASSOC);
    
            $conecDB = null;
    
            return $postulaciones;
        } catch (Exception $e) {
            return $e;
        }
    }
}
    

?>