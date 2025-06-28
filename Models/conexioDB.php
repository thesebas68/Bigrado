<?php

require "variablesDB.php";// Asegúrate de que define $host, $bd, $usuario, $contrasena

try {
    $conecDB = new PDO("mysql:host=$host_Prod;dbname=$bd_Prod;charset=utf8", $usuario_Prod, $contrasena_Prod);
    // Puedes eliminar esta línea en producción
    echo "DB conectada correctamente"; 
} 
catch (PDOException $e) {
     // Registrar error en un archivo (no mostrar en pantalla)
    error_log("[" . date("Y-m-d H:i:s") . "] Error de conexión: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . "/../logs/errores_db.log");
    // Mensaje genérico para el usuario
    die("Ocurrió un error al conectar con la base de datos.");
}

?>
