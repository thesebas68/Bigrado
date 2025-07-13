<?php
// Models/Db/conexioDB.php debería ser incluido en variablesDB.php o donde definas tus variables
require_once __DIR__ . '/variablesDB.php';

class Models_conexionDB {
    
    public function conecDB() {
        try {
            // Importar las variables globales
            global $host_Dev, $bd_Dev, $usuario_Dev, $contrasena_Dev;

            if (!isset($host_Dev, $bd_Dev, $usuario_Dev, $contrasena_Dev)) {
                throw new PDOException("Variables de conexión no definidas");
            }
            
            $dsn = "mysql:host=$host_Dev;dbname=$bd_Dev;charset=utf8";
            $conecDB = new PDO($dsn, $usuario_Dev, $contrasena_Dev);
            
            // Recomiendo descomentar estas líneas para mejor manejo de errores
            $conecDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conecDB->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
            return $conecDB;
            
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
