<?php
require_once "../../../../Models/Programa_Curricular/models-Programa_curricular.php";
$progCurric = new Programa_curricular();

<<<<<<< HEAD
session_start();
$filtros = $_SESSION['reporte_filtros'] ?? [];
=======
if(isset($_POST["sedeCurri"]) || isset($_POST["facultadCurri"]) || isset($_POST["nivelFormacion"])){
        //Si el usuario utiliza el buscador asignando datos, se ejecuta la consulta Específica
        $respuesta = $progCurric->consul_Programa_Curric($_POST["nombre"]=null,$_POST["sedeCurri"],$_POST["facultadCurri"],$_POST["nivelFormacion"]);
}
else{
        //Si el usuario no utiliza el buscador, se ejecuta la consulta General
        $respuesta = $progCurric-> consul_General_Programa_Curric();
}
>>>>>>> d78ebcca741fb8a343a2a45bf3adad7ce585dfa7

$respuesta = $progCurric->consul_Programa_Curric(
    $filtros['sedeCurri'] ?? null,
    $filtros['facultadCurri'] ?? null,
    $filtros['nivelFormacion'] ?? null
);

// Configuración de cabeceras CORRECTA para UTF-8
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Programas_curriculares.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Inicio del documento Excel con BOM (Byte Order Mark) para UTF-8
echo "\xEF\xBB\xBF"; // Esto fuerza la interpretación UTF-8 en Excel

echo "<table border='1'>";
echo "<tr>
        <th>Nombre</th>
        <th>Sede</th>
        <th>Facultad</th>
        <th>Nivel de formación</th>
        <th>Coordinador</th>
        <th>Teléfono</th>
        <th>Correo</th>
      </tr>";

foreach($respuesta as $fila){
    echo "<tr>             
            <td>".$fila["Nombre_Programa_Curricular"]."</td>
            <td>".$fila["Sede_Programa_Curricular"]."</td>
            <td>".$fila["Facultad_Programa_Curricular"]."</td>
            <td>".$fila["Nivel_formacion"]."</td>
            <td>".$fila["Nombre_Coordinador_Curricular"]."</td>
            <td>".$fila["Telefono_Coordinador_Curricular"]."</td>
            <td>".$fila["Correo_Coordinador_Curricular"]."</td>
          </tr>";
}
echo "</table>";
exit();
?>