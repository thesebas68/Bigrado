<?php

require_once __DIR__ . "/../Db/conexioDB.php";

class crear_postulaciones {

    // Método para registrar una nueva postulación
    public function registrar($nombre, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $nombre_emergencia, $parentesco, $telefono_emergencia, $convocatoria, $programa) {
        try {
            // Conexión a la BD
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            // Iniciar transacción
            $conecDB->beginTransaction();

            // 1. Insertar en tabla Usuario - CORREGIDA LA CONSULTA
            $sql_usuario = "INSERT INTO Usuario (Tipo_Identificacion, Numero_Identificacion, Nombres, Fecha_Nacimiento, Lugar_Nacimiento, Nacionalidad, Direccion, Ciudad, Departamento, Telefono, Correo_Electronico, Genero)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_usuario = $conecDB->prepare($sql_usuario);
            $stmt_usuario->execute([$tipo_id, $numero_id, $nombre, $fecha_nac, $lugar_nac, $nacionalidad, $direccion, $ciudad, $departamento, $telefono, $correo, $genero]);

            // Obtener el ID del usuario insertado
            $id_usuario = $conecDB->lastInsertId();

            // 2. Insertar en tabla Inscripcion
            $sql_inscripcion = "INSERT INTO Inscripcion (id_Usuario, id_Universidad_Convenio, id_Programa_Curricular, Nombre_Persona_Emergencia, Parentesco, Telefono)
                                VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_inscripcion = $conecDB->prepare($sql_inscripcion);
            $stmt_inscripcion->execute([$id_usuario, $convocatoria, $programa, $nombre_emergencia, $parentesco, $telefono_emergencia]);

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

    // Método para obtener todas las postulaciones
    public function obtenerPostulaciones($filtros = []) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            $sql = "SELECT 
                        u.id_Usuario,
                        u.Nombres,
                        u.Numero_Identificacion,
                        c.Nombre_Convocatoria,
                        p.Nombre_Programa,
                        i.Estado,
                        i.id as id_inscripcion
                    FROM Usuario u
                    INNER JOIN Inscripcion i ON u.id_Usuario = i.id_Usuario
                    INNER JOIN Universidad_Convenio c ON i.id_Universidad_Convenio = c.id_Universidad_Convenio
                    INNER JOIN Programa_Curricular p ON i.id_Programa_Curricular = p.id_Programa_Curricular
                    WHERE 1=1";

            $params = [];

            // Aplicar filtros
            if (!empty($filtros['busqueda'])) {
                $sql .= " AND (u.Nombres LIKE ? OR u.Numero_Identificacion LIKE ?)";
                $params[] = "%" . $filtros['busqueda'] . "%";
                $params[] = "%" . $filtros['busqueda'] . "%";
            }

            if (!empty($filtros['convocatoria'])) {
                $sql .= " AND i.id_Convocatoria = ?";
                $params[] = $filtros['convocatoria'];
            }

            if (!empty($filtros['programa'])) {
                $sql .= " AND i.id_Programa_Curricular = ?";
                $params[] = $filtros['programa'];
            }

            if (!empty($filtros['estado'])) {
                $sql .= " AND i.Estado = ?";
                $params[] = $filtros['estado'];
            }

            $sql .= " ORDER BY u.Nombres ASC";
            
            $stmt = $conecDB->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al obtener postulaciones: " . $e->getMessage());
            return [];
        }
    }

    // Método para obtener una postulación específica
    public function obtenerPostulacion($id_inscripcion) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            $sql = "SELECT 
                        u.*,
                        i.*,
                        c.Nombre_Convocatoria,
                        p.Nombre_Programa
                    FROM Usuario u
                    INNER JOIN Inscripcion i ON u.id_Usuario = i.id_Usuario
                    INNER JOIN Universidad_Convenio c ON i.id_Universidad_Convenio = c.id_Universidad_Convenio
                    INNER JOIN Programa_Curricular p ON i.id_Programa_Curricular = p.id_Programa_Curricular
                    WHERE i.id = ?";
            
            $stmt = $conecDB->prepare($sql);
            $stmt->execute([$id_inscripcion]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al obtener postulación: " . $e->getMessage());
            return null;
        }
    }

    // Método para buscar estudiantes existentes
    public function buscarEstudiante($termino) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            $sql = "SELECT * FROM Usuario 
                    WHERE Nombres LIKE ? OR Numero_Identificacion LIKE ?
                    LIMIT 10";
            
            $stmt = $conecDB->prepare($sql);
            $stmt->execute(["%$termino%", "%$termino%"]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al buscar estudiante: " . $e->getMessage());
            return [];
        }
    }

    // Método para obtener convocatorias
    public function obtenerConvocatorias() {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            $sql = "SELECT id_Universidad_Convenio, Nombre_Convocatoria FROM Convocatoria WHERE Estado = 'Activa' ORDER BY Nombre_Convocatoria";
            $stmt = $conecDB->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al obtener convocatorias: " . $e->getMessage());
            return [];
        }
    }

    // Método para obtener programas curriculares por convocatoria
    public function obtenerProgramasPorConvocatoria($id_convocatoria) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            $sql = "SELECT DISTINCT p.id_Programa_Curricular, p.Nombre_Programa 
                    FROM Programa_Curricular p
                    INNER JOIN Convocatoria_Programa cp ON p.id_Programa_Curricular = cp.id_Programa_Curricular
                    WHERE cp.id_Universidad_Convenio = ?
                    ORDER BY p.Nombre_Programa";
            
            $stmt = $conecDB->prepare($sql);
            $stmt->execute([$id_convocatoria]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al obtener programas: " . $e->getMessage());
            return [];
        }
    }

    // Método para actualizar datos de una postulación
    public function actualizar($id_inscripcion, $nombre, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $nombre_emergencia, $parentesco, $telefono_emergencia, $convocatoria, $programa) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            // Iniciar transacción
            $conecDB->beginTransaction();

            // Obtener el id_Usuario de la inscripción
            $sql_id = "SELECT id_Usuario FROM Inscripcion WHERE id = ?";
            $stmt_id = $conecDB->prepare($sql_id);
            $stmt_id->execute([$id_inscripcion]);
            $id_usuario = $stmt_id->fetchColumn();

            if (!$id_usuario) {
                throw new Exception("Inscripción no encontrada");
            }

            // Actualizar en tabla Usuario
            $sql_usuario = "UPDATE Usuario SET 
                            Tipo_Identificacion = ?, 
                            Numero_Identificacion = ?, 
                            Nombres = ?, 
                            Fecha_Nacimiento = ?, 
                            Lugar_Nacimiento = ?, 
                            Nacionalidad = ?, 
                            Direccion = ?, 
                            Ciudad = ?, 
                            Departamento = ?, 
                            Telefono = ?, 
                            Correo_Electronico = ?, 
                            Genero = ? 
                            WHERE id_Usuario = ?";
            
            $stmt_usuario = $conecDB->prepare($sql_usuario);
            $stmt_usuario->execute([$tipo_id, $numero_id, $nombre, $fecha_nac, $lugar_nac, $nacionalidad, $direccion, $ciudad, $departamento, $telefono, $correo, $genero, $id_usuario]);

            // Actualizar en tabla Inscripcion
            $sql_inscripcion = "UPDATE Inscripcion SET 
                                id_Universidad_Convenio = ?, 
                                id_Programa_Curricular = ?, 
                                Nombre_Persona_Emergencia = ?, 
                                Parentesco = ?, 
                                Telefono = ? 
                                WHERE id = ?";
            
            $stmt_inscripcion = $conecDB->prepare($sql_inscripcion);
            $stmt_inscripcion->execute([$convocatoria, $programa, $nombre_emergencia, $parentesco, $telefono_emergencia, $id_inscripcion]);

            $conecDB->commit();
            return true;

        } catch (Exception $e) {
            if (isset($conecDB)) {
                $conecDB->rollback();
            }
            error_log("Error al actualizar postulación: " . $e->getMessage());
            return false;
        }
    }

    // Método para eliminar una postulación
    public function eliminar($id_inscripcion) {
        try {
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            // Iniciar transacción
            $conecDB->beginTransaction();

            // Obtener el id_Usuario antes de eliminar
            $sql_id = "SELECT id_Usuario FROM Inscripcion WHERE id = ?";
            $stmt_id = $conecDB->prepare($sql_id);
            $stmt_id->execute([$id_inscripcion]);
            $id_usuario = $stmt_id->fetchColumn();

            if (!$id_usuario) {
                throw new Exception("Inscripción no encontrada");
            }

            // Eliminar inscripción
            $sql_inscripcion = "DELETE FROM Inscripcion WHERE id = ?";
            $stmt_inscripcion = $conecDB->prepare($sql_inscripcion);
            $stmt_inscripcion->execute([$id_inscripcion]);

            // Verificar si el usuario tiene otras inscripciones
            $sql_verificar = "SELECT COUNT(*) FROM Inscripcion WHERE id_Usuario = ?";
            $stmt_verificar = $conecDB->prepare($sql_verificar);
            $stmt_verificar->execute([$id_usuario]);
            $otras_inscripciones = $stmt_verificar->fetchColumn();

            // Si no tiene otras inscripciones, eliminar usuario
            if ($otras_inscripciones == 0) {
                $sql_usuario = "DELETE FROM Usuario WHERE id_Usuario = ?";
                $stmt_usuario = $conecDB->prepare($sql_usuario);
                $stmt_usuario->execute([$id_usuario]);
            }

            $conecDB->commit();
            return true;

        } catch (Exception $e) {
            if (isset($conecDB)) {
                $conecDB->rollback();
            }
            error_log("Error al eliminar postulación: " . $e->getMessage());
            return false;
        }
    }
}

?>