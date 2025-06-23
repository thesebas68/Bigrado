<?php

require "variablesDB.php";

$conecDB = new PDO('mysql:host=localhost;dbname=login', 'root');

try {
    $conecDB = new PDO("mysql:host=$host;dbname=$bd;charset=utf8", $usuario, $contrasena);
    echo "Conexión exitosa";
} 
catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>

?>
