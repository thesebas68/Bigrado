<?php
require_once __DIR__ . "/../Db/conexioDB.php";

class ConvocatoriaModel {
    

    public function  registrarConvocatoria($nombre, 
                $id_convenio, 
                $id_programa, 
                $descripcion, 
                $fecha_inicio, 
                $fecha_cierre, 
                $fecha_inicio_programa, 
                $duracion, 
                $requisitos_generales, 
                $requisitos_academicos, 
                $documentos, 
                $ruta_carta_aceptacion, 
                $proceso_preseleccion, 
                $cronograma, 
                $aclaraciones, 
                $financiacion, 
                $informacion_contacto, 
                $estado){
        
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar la consulta SQL
            $sql= ("INSERT INTO convocatorias (
                nombre, 
                id_convenio, 
                id_programa, 
                descripcion, 
                fecha_inicio, 
                fecha_cierre, 
                fecha_inicio_programa, 
                duracion, 
                requisitos_generales, 
                requisitos_academicos, 
                documentos, 
                ruta_carta_aceptacion, 
                proceso_preseleccion, 
                cronograma, 
                aclaraciones, 
                financiacion, 
                informacion_contacto, 
                estado
            ) VALUES (?,?, ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

               $insertar = $conecDB->prepare($sql);
            // Ejecutar la consulta
            $resultado = $insertar->execute([$nombre, 
                $id_convenio,$id_programa,$descripcion,$fecha_inicio, 
                $fecha_cierre,$fecha_inicio_programa, 
                $duracion,$requisitos_generales, 
                $requisitos_academicos,$documentos,$ruta_carta_aceptacion,$proceso_preseleccion,$cronograma,$aclaraciones,$financiacion,$informacion_contacto,$estado                
            ]);

                // Verificar si se insertó correctamente
            if ($resultado && $insertar->rowCount() > 0) {
                return true;
            } else {
                // Obtener información del error si hay alguno
                $errorInfo = $insertar->errorInfo();
                throw new Exception("Error al registrar: " . $errorInfo[2]);
            }
        } catch (Exception $e) {
             // Registrar el error en logs
            error_log("Error en registrar(): " . $e->getMessage());
            throw $e; // Relanzar la excepción para manejarla en el controlador
        }
    }
    //Para obtener los programas curriculares
    public function obtenerProgramasCurriculares() {
    try {
        $conexion = new connexionDB();
        $conecDB = $conexion->conecDB();
        
        $sql = "SELECT id, nombre FROM programas_curriculares ORDER BY nombre";
        $consulta = $conecDB->prepare($sql);
        $consulta->execute();
        
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener programas curriculares: " . $e->getMessage());
        return [];
    }
}

    
}


?>
