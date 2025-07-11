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
    /**
     * Consulta un programa por filtros
     */
    public function consul_Programa_Curric($nombre, $sedeCurri, $facultadCurri, $nivelFormacion) {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";
            $consultar = $conecDB->prepare("SELECT * FROM Programa_Curricular WHERE Nombre_Programa_Curricular = ? OR Sede_Programa_Curricular = ? OR Facultad_Programa_Curricular = ? OR Nivel_formacion = ?");
            $consultar->execute([$nombre, $sedeCurri, $facultadCurri, $nivelFormacion]);
            $conecDB = null;
            return $consultar->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return $e;
        }
    }
    
}

?>
