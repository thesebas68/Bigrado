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

    // Metodo para mostrar postulaciones creadas
    public function mostrar_postulaciones() {
    try {
        $conexion = new connexionDB();
        $conecDB = $conexion->conecDB();

        // Consulta para obtener las postulaciones
        $sql = "
            SELECT 
            u.Nombres AS Estudiante,
            u.Tipo_Identificacion,
            u.Numero_Identificacion,
            CONCAT(u.Tipo_Identificacion, ' : ', u.Numero_Identificacion) AS Identificacion,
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
            ORDER BY u.Nombres ASC;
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
                u.Nombres AS Estudiante,
                u.Numero_Identificacion AS Identificacion,
                c.Nombre_Convenio AS Convocatoria,
                p.Nombre_Programa AS Programa_Curricular,
                i.Estado
            FROM Inscripcion i
            LEFT JOIN Usuario u 
                ON i.id_Usuario = u.id_Usuario
            LEFT JOIN Universidad_Convenio c 
                ON i.id_Universidad_Convenio = c.id_Universidad_Convenio
            LEFT JOIN Programa_Curricular p 
                ON i.id_Programa_Curricular = p.id_Programa_Curricular
            WHERE i.id_Usuario = :id_usuario
            ORDER BY u.Nombres ASC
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




    // Metodo para editar postulaciones
    public function editar_postulacion($id, $nombre, $tipo_id, $numero_id, $fecha_nac, $lugar_nac, $genero, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $nombre_emergencia, $parentesco, $telefono_emergencia, $id_Universidad_Convenio, $id_Programa_Curricular) {
        try {
            // Conexión a la BD
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            // Iniciar transacción
            $conecDB->beginTransaction();
            // 1. Actualizar en tabla Usuario
            $sql_usuario = "UPDATE Usuario SET Tipo_Identificacion = ?, Numero_Identificacion = ?, Nombres = ?, Fecha_Nacimiento = ?, Lugar_Nacimiento = ?, Nacionalidad = ?, Direccion = ?, Ciudad = ?, Departamento = ?, Correo_Electronico = ?, Telefono = ?, Genero = ? WHERE id_Usuario = ?";
            $stmt_usuario = $conecDB->prepare($sql_usuario);
            $stmt_usuario->execute([$tipo_id, $numero_id, $nombre, $fecha_nac, $lugar_nac, $nacionalidad, $direccion, $ciudad, $departamento, $correo, $telefono, $genero, $id]);
            // 2. Actualizar en tabla Inscripcion
            $sql_inscripcion = "UPDATE Inscripcion SET id_Universidad_Convenio = ?, id_Programa_Curricular = ?, Nombre_Persona_Emergencia = ?, Parentesco = ?, Telefono = ? WHERE id_Usuario = ?";
            $stmt_inscripcion = $conecDB->prepare($sql_inscripcion);
            $stmt_inscripcion->execute([$id_Universidad_Convenio, $id_Programa_Curricular, $nombre_emergencia, $parentesco, $telefono_emergencia, $id]);
            // Confirmar transacción
            $conecDB->commit();
            return true;
        } catch (PDOException $e) {
            // Rollback en caso de error
            if (isset($conecDB)) {
                $conecDB->rollback();
            }
            error_log("Error al editar postulación: " . $e->getMessage());
            return false;
        }
    }

}
    

?>