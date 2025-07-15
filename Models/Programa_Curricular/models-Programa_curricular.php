<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . "/../Db/conexioDB.php";
class Programa_curricular {

    // Agrega un nuevo programa curricular a la base de datos
    public function insert_Programa_Curric($nombre, $sede, $facultad, $coordinador, $telefono, $correo,$nivel_formacion, $usuario_creacion) {
        try {
            
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Sentencia SQL con placeholders para evitar inyecciones SQL
            $sql = "INSERT INTO Programa_Curricular
                    (Nombre_Programa_Curricular, Sede_Programa_Curricular, Facultad_Programa_Curricular, 
                    Nombre_Coordinador_Curricular, Telefono_Coordinador_Curricular, 
                    Correo_Coordinador_Curricular, Nivel_formacion, usuario_creacion) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            // Prepara y ejecuta la consulta con los valores
            $insertar = $conecDB->prepare($sql);
            $insertar->execute([$nombre, $sede, $facultad, $coordinador, $telefono, $correo, $nivel_formacion, $usuario_creacion]);
            $conecDB = null;
            return true;
            } catch (PDOException $e) {
                return $e;
            }
    }


    // Actualiza un programa existente
    public function actua_Programa_Curric($id, $nombre,$sede,$facultad, $coordinador, $telefono, $correo,$nivel_formacion,$usuario_actualizacion) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Sentencia SQL de actualización con placeholders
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

            // Ejecuta la consulta con los parámetros
            $actualizar->execute([$nombre, $sede, $facultad, $coordinador, $telefono, $correo, $nivel_formacion, $usuario_actualizacion, $id]);

            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }
    // Elimina un programa existente
    public function elim_Programa_Curric($id,) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Sentencia SQL de eliminación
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

    // Consulta general de programas curriculares
    public function consul_General_Programa_Curric() {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Consulta para obtener todos los programas curriculares
            $consult_General = $conecDB->prepare("SELECT * FROM programa_curricular ");
            $consult_General->execute();
            $conecDB = null;
            // Retorna todos los resultados como arreglo asociativo
            $lista = $consult_General->fetchAll(PDO::FETCH_ASSOC);
            return $lista;
        } catch (Exception $e) {
            return $e;
        }
    }

    // Filtra programas curriculares según criterios opcionales
    public function filtrarProgramasCurriculares($nombre, $sede, $facultad, $formacion) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            // Inicia con una condición verdadera para facilitar concatenación de filtros
            $sql = "SELECT * FROM Programa_Curricular WHERE 1=1"; // No filtro por estado, ya que no existe campo Estado
            $params = [];

            // Aplica los filtros si están definidos       
            if (!empty($nombre)) { // Si se proporcionó un nombre, se agrega una condición al SQL para buscar coincidencias parciales
                $sql .= " AND Nombre_Programa_Curricular LIKE ?"; // Se utiliza el operador LIKE junto con comodines (%) para permitir búsquedas por texto parcial
                $params[] = "%$nombre%"; // Se rodea el valor con % para buscar cualquier coincidencia que lo contenga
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


    // Reporte con filtros
    public function consul_Programa_Curric($sedeCurri = null, $facultadCurri = null, $nivelFormacion = null) {
        try {
            // Instanciar la conexión
                $conexion = new connexionDB();
                $conecDB = $conexion->conecDB();
            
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

            // Orden alfabético por nombre del programa
            $sql .= " ORDER BY Nombre_Programa_Curricular ASC";
            
            $consultar = $conecDB->prepare($sql);
            $consultar->execute($params);
            
            return $consultar->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            // Log de error para seguimiento
            error_log("Error en consul_Programa_Curric: " . $e->getMessage());
            return [];
        } finally {
            $conecDB = null;
        }
    }
    
}

?>
