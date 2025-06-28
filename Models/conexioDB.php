<?php

require "variablesDB.php";// Asegúrate de que define $host, $bd, $usuario, $contrasena

try {
    $conecDB = new PDO("mysql:host=$host_Dev;dbname=$bd_Dev;charset=utf8", $usuario_Dev, $contrasena_Dev);
<<<<<<< HEAD
    // ;port=$port_Dev;
=======
    // ;port=$port_Dev
>>>>>>> 5db2843b9fd8842cbdc24dbad9f8c61efec73c47
    // Puedes eliminar esta línea en producción
    echo "DB conectada correctamente"; 
} 
catch (PDOException $e) {
    // Mensaje genérico para el usuario
    die("Ocurrió un error al conectar con la base de datos. $e");
}

?>
