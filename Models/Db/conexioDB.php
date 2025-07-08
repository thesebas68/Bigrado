<?php
require_once __DIR__ . '/variablesDB.php';

try {
    // Puedes incluir el puerto si lo necesitas: ;port=$port_Dev
    $dsn = "mysql:host=$host_Dev;dbname=$bd_Dev;charset=utf8";
    $conecDB = new PDO($dsn, $usuario_Dev, $contrasena_Dev);
    
    // Opcional: establecer modo de error
    $conecDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Muestra un error genérico (no sensible)
    die("Ocurrió un error al conectar con la base de datos.");
    
    // Solo para desarrollo, puedes descomentar esto:
    // die("Error: " . $e->getMessage());
}
?>
