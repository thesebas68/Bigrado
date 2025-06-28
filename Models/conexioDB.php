<?php

require "variablesDB.php"; // Asegúrate de que define $host_Dev, $bd_Dev, $usuario_Dev, $contrasena_Dev

try {
    // Crear la conexión PDO
    $conecDB = new PDO("mysql:host=$host_Dev;dbname=$bd_Dev;charset=utf8", $usuario_Dev, $contrasena_Dev);

    // Activar el modo de errores para PDO
    $conecDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Solo para desarrollo: mensaje de éxito
    echo "DB conectada correctamente";
} catch (PDOException $e) {
    // Mensaje genérico seguro
    die("Ocurrió un error al conectar con la base de datos.");
    // Si estás en entorno de desarrollo y necesitas detalles, puedes usar:
    // die("Error: " . $e->getMessage());
}

?>
