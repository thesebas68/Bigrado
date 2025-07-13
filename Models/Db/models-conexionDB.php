<?php
require_once __DIR__ . '/variablesDB.php';

class Models_conexionDB {
    
    public function conecDB() {
        try {
            // Verifica que las variables necesarias estén definidas
            if (!isset($host_Dev, $bd_Dev, $usuario_Dev, $contrasena_Dev)) {
                throw new PDOException("Variables de conexión no definidas");
            }
            
            // Puedes incluir el puerto si lo necesitas: ;port=$port_Dev
            $dsn = "mysql:host=$host_Dev;dbname=$bd_Dev;charset=utf8";
            $conecDB = new PDO($dsn, $usuario_Dev, $contrasena_Dev);
            
            // Configuración importante para PDO
            // $conecDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // $conecDB->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            // $conecDB->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
           echo "Conexión establecida correctamente";
            return $conecDB;
            
        } catch (PDOException $e) {
                die("Ocurrió un error al conectar con la base de datos. Por favor, intente más tarde. $e" );
            }
        }
    }

?>
