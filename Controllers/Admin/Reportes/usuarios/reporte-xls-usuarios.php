<?php
require_once "../../../../Models/Admin/models-usuarios.php";


session_start();
// Verificar si hay una sesión activa y permisos
// if (!isset($_SESSION['usuario'])) {
//     header('Location: ../../../../Views/Page/Login/login.php');
//     exit();
// }

$filtros = $_SESSION['reporte_usuarios'] ?? [];

$usuario = new crear_usuario();
$respuesta = $usuario->consul_usuarios(
    $filtros['rol'] ?? null,
    $filtros['genero'] ?? null,
    $filtros['ciudad'] ?? null,
    $filtros['estado'] ?? null
);

// Configuración de cabeceras CORRECTA para UTF-8
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=usuarios.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Inicio del documento Excel con BOM (Byte Order Mark) para UTF-8
echo "\xEF\xBB\xBF"; // Esto fuerza la interpretación UTF-8 en Excel

echo "<table border='1'>";
echo "<tr>
        <th>Tipo de identificacion</th>
        <th>Número de identificacion</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Fecha de nacimiento</th>
        <th>Lugar de nacimiento</th>
        <th>Nacionalidad</th>
        <th>Direccion</th>
        <th>Ciudad</th>
        <th>Departamento</th>
        <th>Teléfono</th>
        <th>Correo electrónico</th>
        <th>Genero</th>
        <th>Estado</th>
        <th>Rol</th>
      </tr>";


foreach($respuesta as $fila){
    echo "<tr>             
            <td>".$fila["Tipo_Identificacion"]."</td>
            <td>".$fila["Numero_Identificacion"]."</td>
            <td>".$fila["Nombres"]."</td>
            <td>".$fila["Apellidos"]."</td>
            <td>".$fila["Fecha_Nacimiento"]."</td>
            <td>".$fila["Lugar_Nacimiento"]."</td>
            <td>".$fila["Nacionalidad"]."</td>
            <td>".$fila["Direccion"]."</td>
            <td>".$fila["Ciudad"]."</td>
            <td>".$fila["Departamento"]."</td>
            <td>".$fila["Telefono"]."</td>
            <td>".$fila["Correo_Electronico"]."</td>
            <td>".$fila["Genero"]."</td>
            <td>".$fila["Estado"]."</td>
            <td>".$fila["Rol"]."</td>
        </tr>";
}
echo "</table>";
exit();
?>