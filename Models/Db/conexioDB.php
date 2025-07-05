<?php
require_once __DIR__ . "/../Db/variablesDB.php";

// require "../../Models/Db/variablesDB.php";
// Asegúrate de que define $host, $bd, $usuario, $contrasena

try {
    $conecDB = new PDO("mysql:host=$host_Dev;dbname=$bd_Dev;charset=utf8", $usuario_Dev, $contrasena_Dev);

    // ;port=$port_Dev
    // Puedes eliminar esta línea en producción
    echo "DB conectada correctamente"; 
} 
catch (PDOException $e) {
    // Mensaje genérico para el usuario
    die("Ocurrió un error al conectar con la base de datos. $e");
}

?>
