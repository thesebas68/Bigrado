<?php

class Programa_curricular {

    /**
     * Agrega un nuevo programa curricular a la base de datos
     */
    public function agregar_programa($programa, $coordinador, $telefono, $correo) {
        try {
            include "conexioDB.php";
            $insertar = $conexion->prepare("INSERT INTO programa_curricular (programa, coordinador, telefono, correo) VALUES (?, ?, ?, ?)");
            $insertar->execute([$programa, $coordinador, $telefono, $correo]);
            $conexion = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Actualiza un programa existente
     */
    public function actualizar_programa($id, $programa, $coordinador, $telefono, $correo) {
        try {
            include "conexioDB.php";
            $actualizar = $conexion->prepare("UPDATE programa_curricular SET programa = ?, coordinador = ?, telefono = ?, correo = ? WHERE id = ?");
            $actualizar->execute([$programa, $coordinador, $telefono, $correo, $id]);
            $conexion = null;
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
            include "conexioDB.php";
            $eliminar = $conexion->prepare("DELETE FROM programa_curricular WHERE id = ?");
            $eliminar->execute([$id]);
            $conexion = null;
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
            include "conexioDB.php";
            $consultar = $conexion->prepare("SELECT * FROM programa_curricular WHERE id = ?");
            $consultar->execute([$id]);
            $conexion = null;
            return $consultar->fetchAll();
        } catch (Exception $e) {
            return $e;
        }
    }
}

?>
