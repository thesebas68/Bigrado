<?php

class Programa_curricular {

    /**
     * Agrega un nuevo programa curricular a la base de datos
     */
    public function agregar_programa($Nombre_Programa_Curricular, $Nombre_Coordinador_Curricular, $Telefono_Coordinador_Curricular, $Correo_Coordinador_Curricular) {
        try {
            require_once "conexioDB.php"; // Asegúrate de que la ruta sea correcta
            $insertar = $conecDB->prepare("INSERT INTO programa_curricular (Nombre_Programa_Curricular, Nombre_Coordinador_Curricular, Telefono_Coordinador_Curricular, Correo_Coordinador_Curricular) VALUES (?, ?, ?, ?)");
            $insertar->execute([$programa, $coordinador, $telefono, $correo]);
            $lista = $insertar->fetchAll(PDO::FETCH_NUM);
            $conecDB = null;
            return $lista;
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Actualiza un programa existente
     */
    public function actualizar_programa($id, $programa, $coordinador, $telefono, $correo) {
        try {
            include "../Models/conexioDB.php";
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
    public function eliminar_programa($id) {
        try {
            include "../Models/conexioDB.php";
            $eliminar = $conecDB->prepare("DELETE FROM programa_curricular WHERE id = ?");
            $eliminar->execute([$id]);
            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Consulta un programa por ID
     */
    public function consultar_programa($id) {
        try {
            include "../Models/conexioDB.php";
            $consultar = $conecDB->prepare("SELECT * FROM programa_curricular WHERE id = ?");
            $consultar->execute([$id]);
            $conecDB = null;
            return $consultar->fetchAll();
        } catch (Exception $e) {
            return $e;
        }
    }
}

?>
