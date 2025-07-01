<?php

class Programa_curricular {

    /**
     * Agrega un nuevo programa curricular a la base de datos
     */
    public function insert_Programa_Curric($Nom_Prog_Curri, $Nom_Coord_Curri, $Tel_Coord_Curri, $Correo_Coord_Curri) {
        try {
            require_once "../Db/conexioDB.php"; // Asegúrate de que la ruta sea correcta
            $insertar = $conecDB->prepare("INSERT INTO programa_curricular (Nom_Prog_Curri, Nom_Coord_Curri, Tel_Coord_Curri, Correo_Coord_Curri) VALUES (?, ?, ?, ?)");
            $insertar->execute([$Nom_Prog_Curri, $Nom_Coord_Curri, $Tel_Coord_Curri, $Correo_Coord_Curri]);
            $lista = $insertar->fetchAll(PDO::FETCH_ASSOC);
            $conecDB = null;
            return $lista;
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Actualiza un programa existente
     */
    public function actua_Programa_Curric($id, $programa, $coordinador, $telefono, $correo) {
        try {
            include "../Db/conexioDB.php";
            $actualizar = $conecDB->prepare("UPDATE programa_curricular SET programa = ?, coordinador = ?, telefono = ?, correo = ? WHERE id = ?");
            $actualizar->execute([$programa, $coordinador, $telefono, $correo, $id]);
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
            include "../Db/conexioDB.php";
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
    public function consul_General_Programa_Curric($id) {
        try {
            include "../Models/conexioDB.php";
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
            include "../Models/conexioDB.php";
            $consultar = $conecDB->prepare("SELECT * FROM programa_curricular WHERE id = ?");
            $consultar->execute([$id]);
            $conecDB = null;
            return $consultar->fetchAll(PDO::FETCH_ASSOC);
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }
}

?>
