<?php

class Programa_curricular {

    /**
     * Agrega un nuevo programa curricular a la base de datos
     */
   public function insert_Programa_Curric($nombre,$sede,$facultad, $coordinador, $telefono, $correo) {
        try {
            // require_once "../Db/conexioDB.php";
            require_once __DIR__ . "/../Db/conexioDB.php";

            $sql = "INSERT INTO Programa_Curricular 
                (Nombre_Programa_Curricular,Sede_Programa_Curricular,Facultad_Programa_Curricular, Nombre_Coordinador_Curricular, Telefono_Coordinador_Curricular, Correo_Coordinador_Curricular) 
                VALUES (?, ?, ?, ?)";

            $insertar = $conecDB->prepare($sql);
            $insertar->execute([$nombre,$sede,$facultad, $coordinador, $telefono, $correo]);

            return true;

        } catch (PDOException $e) {
            return $e;
        }
    }

    /**
     * Actualiza un programa existente
     */
    public function actua_Programa_Curric($id, $nombre,$sede,$facultad, $coordinador, $telefono, $correo) {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";
            $actualizar = $conecDB->prepare("UPDATE programa_curricular SET Nombre_Programa_Curricular = ?, Sede_Programa_Curricular = ?, Facultad_Programa_Curricular = ?, , Nombre_Coordinador_Curricular = ?, Telefono_Coordinador_Curricular = ?,Correo_Coordinador_Curricular = ? WHERE id = ?");
            $actualizar->execute([$nombre,$sede,$facultad, $coordinador, $telefono, $correo, $id]);
            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Elimina un programa por ID
     */
    public function elim_Programa_Curric($id) {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";
            $eliminar = $conecDB->prepare("DELETE FROM programa_curricular WHERE id = ?");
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
            $consult_General = $conecDB->prepare("SELECT * FROM programa_curricular");
            $consult_General->execute();
            $conecDB = null;
            $lista = $consult_General->fetchAll(PDO::FETCH_ASSOC);
            return $lista;
        } catch (Exception $e) {
            return $e;
        }
    }
    /**
     * Consulta un programa por ID
     */
    public function consul_Programa_Curric($id) {
        try {
            require_once __DIR__ . "/../Db/conexioDB.php";
            $consultar = $conecDB->prepare("SELECT * FROM programa_curricular WHERE id = ?");
            $consultar->execute([$id]);
            $conecDB = null;
            return $consultar->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return $e;
        }
    }
}

?>
