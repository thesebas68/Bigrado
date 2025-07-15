<?php
require_once __DIR__ . '/variablesDB.php';

class connexionDB{

    public function conecDB() {
       
        try {
            // Puedes incluir el puerto si lo necesitas: ;port=$port_Dev
             global $host_Dev, $bd_Dev, $usuario_Dev, $contrasena_Dev;
             if (!isset($host_Dev, $bd_Dev, $usuario_Dev, $contrasena_Dev)) {
                throw new PDOException("Variables de conexión no definidas");
            }
            
            $dsn = "mysql:host=$host_Dev;dbname=$bd_Dev;charset=utf8";
            $conecDB = new PDO($dsn, $usuario_Dev, $contrasena_Dev);
    
            

            // Opcional: establecer modo de error
            $conecDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conecDB->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            return $conecDB;

} catch (PDOException $e) {
    // Muestra un error genérico (no sensible)
    die("Ocurrió un error al conectar con la base de datos.");
    
    // Solo para desarrollo, puedes descomentar esto:
    // die("Error: " . $e->getMessage());
}
    }
}


?>
