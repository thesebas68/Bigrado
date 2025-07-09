<?php
//El contenido será Excel y acepta caracteres especiales
header("Content-Type: application/vnd.ms-excel; charset=ISO-8859-1");
//Se comporta descargando un archivo y lo nombre usuarios.xls
header("Content-Disposition: attachment; filename=Programas_curriculares.xls");
header("Pragma: no-cache");
header("Expires: 0");

ob_start();

//Carga los datos de la ruta específica, para este caso desde los datos de sesión
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";
$progCurric = new Programa_curricular();
$respuesta = $progCurric-> consul_General_Programa_Curric();

//Crea una tabla, el Excel asumirá esta disposición
//Los datos pueden asumir caracteres especiales
echo "<meta http-equiv='Content-Type' content='text/html; charset=ISO-8859-1'>";
echo "<table>
        <tr>
                <th>Nombre</th>
                <th>Sede</th>
                <th>Facultad</th>
                <th>Nivel de formacion</th>
                <th>Coordinador</th>
                <th>Teléfono</th>
                <th>Correo</th>
        </tr>";

foreach($respuesta as $fila){
    echo "<tr>             
                <td>".utf8_decode($fila["Nombre_Programa_Curricular"])."</td>
                <td>".utf8_decode($fila["Sede_Programa_Curricular"])."</td>
                <td>".utf8_decode($fila["Facultad_Programa_Curricular"])."</td>
                <td>".utf8_decode($fila["Nivel_formacion"])."</td>
                <td>".utf8_decode($fila["Nombre_Coordinador_Curricular"])."</td>
                <td>".utf8_decode($fila["Telefono_Coordinador_Curricular"])."</td>
                <td>".utf8_decode($fila["Correo_Coordinador_Curricular"])."</td>
        </tr>";
}
echo "</table>";

?>