<?php

class Programa_curricular {

    /**
     * Agrega un nuevo programa curricular a la base de datos
     */
    public function insert_Programa_Curric($nombre, $sede, $facultad, $coordinador, $telefono, $correo,$nivel_formacion, $usuario_creacion) {
    try {
        require_once __DIR__ . "/../Db/conexioDB.php";

        $sql = "INSERT INTO Programa_Curricular
                (Nombre_Programa_Curricular, Sede_Programa_Curricular, Facultad_Programa_Curricular, 
                Nombre_Coordinador_Curricular, Telefono_Coordinador_Curricular, 
                Correo_Coordinador_Curricular, Nivel_formacion, usuario_creacion) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $insertar = $conecDB->prepare($sql);
        $insertar->execute([$nombre, $sede, $facultad, $coordinador, $telefono, $correo, $nivel_formacion, $usuario_creacion]);
        $conecDB = null;
        return true;
        } catch (PDOException $e) {
            return $e;
        }
    }


    /**
     * Actualiza un programa existente
     */
    public function actua_Programa_Curric($id, $nombre,$sede,$facultad, $coordinador, $telefono, $correo,$nivel_formacion,$usuario_actualizacion) {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";
           $actualizar = $conecDB->prepare("UPDATE Programa_Curricular 
                SET Nombre_Programa_Curricular = ?, 
                    Sede_Programa_Curricular = ?, 
                    Facultad_Programa_Curricular = ?, 
                    Nombre_Coordinador_Curricular = ?, 
                    Telefono_Coordinador_Curricular = ?, 
                    Correo_Coordinador_Curricular = ?, 
                    Nivel_formacion = ?, 
                    usuario_actualizacion = ? 
                WHERE id_Programa_Curricular = ?");

            $actualizar->execute([$nombre, $sede, $facultad, $coordinador, $telefono, $correo, $nivel_formacion, $usuario_actualizacion, $id]);

            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Elimina un programa por ID
     */
    // public function elim_Programa_Curric($id) {
    //     try {
    //         require_once __DIR__ . "/../Db/conexioDB.php";
    //         $sql = "UPDATE Programa_Curricular 
    //             SET estado = 'I', 
    //                 usuario_actualizacion = ?,
    //                 fecha_actualizacion = NOW()
    //             WHERE id_Programa_Curricular = ?";
    //         $deshabilitar = $conecDB->prepare($sql);
    //         $deshabilitar ->execute([$usuario_actualizacion, $id]);
    //         $conecDB = null;
    //         return true;
    //     } catch (Exception $e) {
    //         return $e;
    //     }
    // }
    public function elim_Programa_Curric($id,) {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";
            $sql = "DELETE FROM Programa_Curricular 
               WHERE id_Programa_Curricular = ?";
            $eliminar = $conecDB->prepare($sql);
            $eliminar->execute([$id]);
            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Consulta General de programas curriculares
     */
    public function consul_General_Programa_Curric() {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";
            $consult_General = $conecDB->prepare("SELECT * FROM programa_curricular ");
            $consult_General->execute();
            $conecDB = null;
            $lista = $consult_General->fetchAll(PDO::FETCH_ASSOC);
            return $lista;
        } catch (Exception $e) {
            return $e;
        }
    }

    public function filtrarProgramasCurriculares($nombre, $sede, $facultad, $formacion) {
    try {
        require_once __DIR__ . "/../Db/conexioDB.php";

        $sql = "SELECT * FROM Programa_Curricular WHERE 1=1"; // No filtro por estado, ya que no existe campo Estado
        $params = [];

        if (!empty($nombre)) {
            $sql .= " AND Nombre_Programa_Curricular LIKE ?";
            $params[] = "%$nombre%";
        }
        if (!empty($sede)) {
            $sql .= " AND Sede_Programa_Curricular = ?";
            $params[] = $sede;
        }
        if (!empty($facultad)) {
            $sql .= " AND Facultad_Programa_Curricular = ?";
            $params[] = $facultad;
        }
        if (!empty($formacion)) {
            $sql .= " AND Nivel_formacion = ?";
            $params[] = $formacion;
        }

        $consulta = $conecDB->prepare($sql);
        $consulta->execute($params);
        $conecDB = null;

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}




    /**
     * Consulta un programa por filtros
     */
    public function consul_Programa_Curric($sedeCurri = null, $facultadCurri = null, $nivelFormacion = null) {
    try {
        require_once __DIR__ . "/../Db/conexioDB.php";
        
        $sql = "SELECT 
                Nombre_Programa_Curricular,
                Sede_Programa_Curricular,
                Facultad_Programa_Curricular,
                Nivel_formacion,
                Nombre_Coordinador_Curricular,
                Telefono_Coordinador_Curricular,
                Correo_Coordinador_Curricular
                FROM Programa_Curricular WHERE 1=1";
        
        $params = [];
        
        if (!empty($sedeCurri)) {
            $sql .= " AND Sede_Programa_Curricular = ?";
            $params[] = $sedeCurri;
        }
        
        if (!empty($facultadCurri)) {
            $sql .= " AND Facultad_Programa_Curricular = ?";
            $params[] = $facultadCurri;
        }
        
        if (!empty($nivelFormacion)) {
            $sql .= " AND Nivel_formacion = ?";
            $params[] = $nivelFormacion;
        }
        
        $sql .= " ORDER BY Nombre_Programa_Curricular ASC";
        
        $consultar = $conecDB->prepare($sql);
        $consultar->execute($params);
        
        return $consultar->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error en consul_Programa_Curric: " . $e->getMessage());
        return [];
    } finally {
        $conecDB = null;
    }
    }
    
}

?>
