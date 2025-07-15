<?php
// Asegúrate de que este archivo exista y defina $conecDB como instancia PDO
require_once "../../Models/Db/conexioDB.php"; 
class estudiante_personal {

    // Método para insertar un nuevo estudiante en la base de datos
    public function Insertar($nombres, $apellidos, $tipo_documento, $numero_documento,$lugar_nacimiento, $fecha_nacimiento, $direccion,$ciudad, $telefono, $correo, $genero
    ) {
        try {
            // Asegúrate de que la clase connexionDB esté correctamente definida y el método conecDB retorne una instancia PDO
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            $insertar = $conecDB->prepare("INSERT INTO Usuario (Nombres, Apellidos, Tipo_Identificacion, Numero_Identificacion, Lugar_Nacimiento, Fecha_Nacimiento, Direccion, Ciudad, Telefono, Correo_Electronico, Genero) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $insertar->execute([
                $nombres, $apellidos, $tipo_documento, $numero_documento,
                $lugar_nacimiento, $fecha_nacimiento, $direccion,
                $ciudad, $telefono, $correo, $genero
            ]);
            // Cierra conexión explícitamente
            $conecDB = null;
            return true;
        } catch (Exception $e) {
            return $e->getMessage(); // Retorna el error para manejarlo desde el controlador
        }
    }

    // Método para obtener los datos del estudiante por número de documento
    public function ObtenerPorDocumento($numero_documento) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();

            $sql = "SELECT * FROM Usuario WHERE Numero_Identificacion = ?";
            $stmt = $conecDB->prepare($sql);
            $stmt->execute([$numero_documento]);

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            $conecDB = null;

            return $resultado ?: null; // Devuelve null si no encuentra
        } catch (PDOException $e) {
            return null; // Manejo simple de errores
        }
    }
    public function Actualizar($id,$nombres,$apellidos,$tipo_documento,$numero_identificacion,$lugar_nacimiento,$fecha_nacimiento,$direccion,$ciudad,$telefono,$correo_electronico,$genero) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de actualización
            $actualizar = $conecDB->prepare("UPDATE Usuario SET 
            Nombres=:nombres, 
            Apellidos=:apellidos,
            Tipo_Identificacion=:tipo_documento, 
            Numero_Identificacion=:numero_identificacion, 
            Lugar_Nacimiento=:lugar_nacimiento, 
            Fecha_Nacimiento=:fecha_nacimiento, 
            Direccion=:direccion, 
            Ciudad=:ciudad, 
            Telefono=:telefono, 
            Correo_Electronico=:correo_electronico, 
            Genero=:genero 
            WHERE id=:id");
            $actualizar->execute([
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'tipo_documento' => $tipo_documento,
                'numero_identificacion' => $numero_identificacion,
                'lugar_nacimiento' => $lugar_nacimiento,
                'fecha_nacimiento' => $fecha_nacimiento,
                'direccion' => $direccion,
                'ciudad' => $ciudad,
                'telefono' => $telefono,
                'correo_electronico' => $correo_electronico,
                'genero' => $genero,
                'id' => $id
            ]);
            $conecDB = null;
            return true;
            
        } catch (Exception $e) {
         return $e->getMessage(); 
        }
    }
}

class estudiante_emergencia {
    public function Insertar($nombre_contacto, $telefono_contacto, $parentesco, $direccion_contacto, $correo_contacto) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de inserción
            $insertar = $conecDB->prepare("INSERT INTO Inscripcion (Nombre_Persona_Emergencia, Telefono, Parentesco, Direccion, Correo) VALUES (?, ?, ?, ?, ?)");
            $insertar->execute([$nombre_contacto, $telefono_contacto, $parentesco, $direccion_contacto, $correo_contacto]);
            $conecDB = null; // Cerrar conexión
            return true;
        } catch (Exception $e) {
            return $e->getMessage(); // Retorna el error para manejarlo desde el controlador
        }
    }
public function ObtenerPorCorreo($correo_contacto) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de selección
            $sql = "SELECT * FROM Inscripcion WHERE Correo = ?";
            $stmt = $conecDB->prepare($sql);
            $stmt->execute([$correo_contacto]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $conecDB = null;
            return $resultado ?: null; // Devuelve null si no encuentra
        } catch (PDOException $e) {
            return null; // Manejo simple de errores
        }
    }
    public function Actualizar($id, $nombre_contacto, $telefono_contacto, $relacion_contacto, $direccion_contacto, $correo_contacto) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de actualización

            $actualizar = $conecDB->prepare("
                UPDATE Inscripcion 
                SET 
                    Nombre_Persona_Emergencia = :nombre_contacto,
                    Telefono = :telefono_contacto,
                    Parentesco = :relacion_contacto,
                    Direccion = :direccion_contacto,
                    Correo = :correo_contacto
                WHERE id = :id
            ");

            $actualizar->execute([
                ':nombre_contacto' => $nombre_contacto,
                ':telefono_contacto' => $telefono_contacto,
                ':relacion_contacto' => $relacion_contacto,
                ':direccion_contacto' => $direccion_contacto,
                ':correo_contacto' => $correo_contacto,
                ':id' => $id
            ]);

            $conecDB = null;
            return true;

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    
}

class estudiante_programa_curricular {
    public function Insertar($programa,$sede,$facultad,$papa,$coordinador,$telefono_coordinador,$correo_coordinador) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de inserción
            $insertar = $conecDB->prepare("INSERT INTO Programa_Curricular (Nombre_Programa_Curricular, Sede_Programa_Curricular, Facultad_Programa_Curricular, Papa, Nombre_Coordinador_Curricular, Telefono_Coordinador_Curricular, Correo_Coordinador_Curricular) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insertar->execute([$programa, $sede, $facultad, $papa, $coordinador, $telefono_coordinador, $correo_coordinador]);
            $conecDB = null; // Cerrar conexión
            return true;
        } catch (Exception $e) {
            return $e->getMessage(); // Retorna el error para manejarlo desde el controlador
        }
    }
            public function Actualizar($id,$programa,$sede,$facultad,$papa,$coordinador,$telefono,$correo) {
            try {
                // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de actualización
                $actualizar = $conecDB->prepare("UPDATE Programa_Curricular SET 
                Programa=:programa, 
                Sede=:sede, 
                Facultad=:facultad, 
                PAPA=:papa, 
                Coordinador=:coordinador, 
                Telefono=:telefono, 
                Correo=:correo 
                WHERE id=:id");
                $actualizar->execute([
                    'programa' => $programa,
                    'sede' => $sede,
                    'facultad' => $facultad,
                    'papa' => $papa,
                    'coordinador' => $coordinador,
                    'telefono' => $telefono,
                    'correo' => $correo,
                    'id' => $id
                ]);
                $conecDB = null;
                return true;
                
            } catch (Exception $e) {
             return $e->getMessage(); 
            }
        }
}

class estudiante_modalidad {
    public function Insertar($modalidad, $prorroga, $fecha_inicio, $fecha_fin, $duracion_meses, $credito_cursar) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB(); 
            // Preparar y ejecutar la consulta de inserción
            $insertar = $conecDB->prepare("INSERT INTO Inscripcion (Modalidad, Prorroga, Fecha_Inicio, Fecha_Fin, Duracion_Meses, Creditos) VALUES (?, ?, ?, ?, ?, ?)");
            $insertar->execute([$modalidad, $prorroga, $fecha_inicio, $fecha_fin, $duracion_meses, $credito_cursar]);
            $conecDB = null; // Cerrar conexión
            return true;
        } catch (Exception $e) {
            return $e->getMessage(); // Retorna el error para manejarlo desde el controlador
        }
    }
    public function Actualizar($modalidad, $prorroga, $fecha_inicio, $fecha_fin, $duracion_meses, $credito_cursar) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de actualización
            $actualizar = $conecDB->prepare("UPDATE Inscripcion SET 
            Modalidad=:modalidad, 
            Prorroga=:prorroga, 
            Fecha_Inicio=:fecha_inicio, 
            Fecha_Fin=:fecha_fin, 
            Duracion_Meses=:duracion_meses, 
            Credito_Cursar=:credito_cursar
            WHERE id=:id");
            $actualizar->execute([
                'modalidad' => $modalidad,
                'prorroga' => $prorroga,
                'fecha_inicio' => $fecha_inicio,
                'fecha_fin' => $fecha_fin,
                'duracion_meses' => $duracion_meses,
                'credito_cursar' => $credito_cursar
            ]);
            $conecDB = null;
            return true;
            
        } catch (Exception $e) {
         return $e->getMessage(); 
        }
    }
}  
 class estudiante_aval_consejo {
    public function Insertar($fecha_inicio, $fecha_fin, $nombre_universidad, $fecha_aval, $numero_acta, $secretaria_facultad, $documento) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de inserción
            $insertar = $conecDB->prepare("INSERT INTO Aval_Consejo (Semestre_Fecha_Inicio, Semestre_Fecha_Fin, id_Universidad_Convenio, Fecha_Aval_Consejo, Numero_Acta_Consejo, Nombre_Secretaria_Facultad, Aval_Consejo) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insertar->execute([$fecha_inicio, $fecha_fin, $nombre_universidad, $fecha_aval, $numero_acta, $secretaria_facultad, $documento]);
            $conecDB = null; // Cerrar conexión
            return true;
        } catch (Exception $e) {
            return $e; // Retorna el error para manejarlo desde el controlador
        }
    }
    public function Actualizar($id, $fecha_inicio, $fecha_fin, $nombre_universidad, $fecha_aval, $numero_acta, $secretaria_facultad, $documento) {
        try {
            // Instanciar la conexión
            $conexion = new connexionDB();
            $conecDB = $conexion->conecDB();
            // Preparar y ejecutar la consulta de actualización
            $actualizar = $conecDB->prepare("UPDATE Aval_Consejo SET Semestre_Fecha_Inicio = ?, Semestre_Fecha_Fin = ?, id_Universidad_Convenio = ?, Fecha_Aval_Consejo = ?, Numero_Acta_Consejo = ?, Nombre_Secretaria_Facultad = ?, Aval_Consejo = ? WHERE id_Aval_Consejo = ?");
            $actualizar->execute([$fecha_inicio, $fecha_fin, $nombre_universidad, $fecha_aval, $numero_acta, $secretaria_facultad, $documento, $id]);
            $conecDB = null; // Cerrar conexión
            return true;
        } catch (Exception $e) {
            return $e; // Retorna el error para manejarlo desde el controlador
        }
    }    
}
?>
