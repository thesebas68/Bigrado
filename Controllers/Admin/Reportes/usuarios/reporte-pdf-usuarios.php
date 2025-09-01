<?php
ob_start(); // Iniciar buffer de salida

require_once '../../../lib/fpdf/fpdf.php';
require_once "../../../../Models/Admin/models-usuarios.php";
session_start();
// Verificar si hay una sesión activa y permisos
// if (!isset($_SESSION['usuario'])) {
//     header('Location: ../../../../Views/Page/Login/login.php');
//     exit();
// }
$filtros = $_SESSION['reporte_usuarios'] ?? [];
// Recibir parámetros de filtro
$rol = $filtros['rol'] ?? null;
$genero = $filtros['genero'] ?? null;
$ciudad = $filtros['ciudad'] ?? null;
$estado = $filtros['estado'] ?? null;



$usuario = new crear_usuario();
$respuesta = $usuario->consul_usuarios($rol, $genero, $ciudad, $estado);

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Reporte de Usuarios', 0, 1, 'C');
        $this->Ln(5);

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(11, 10, 'Tipo', 1);
        $this->Cell(25, 10, 'Identificacion', 1);
        $this->Cell(30, 10, 'Nombre', 1);
        $this->Cell(30, 10, 'Apellido', 1);       
        $this->Cell(25, 10, 'Telefono', 1);
        $this->Cell(50, 10, 'Correo electronico', 1);
        $this->Cell(15, 10, 'Estado', 1);
        $this->Cell(8, 10, 'Rol', 1);
        $this->Ln();
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo(), 0, 0, 'C');
    }
}
// Limpiar cualquier salida previa
ob_end_clean();

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

foreach($respuesta as $fila){
    $pdf->Cell(11, 8, utf8_decode($fila["Tipo_Identificacion"]), 1);
    $pdf->Cell(25, 8, utf8_decode($fila["Numero_Identificacion"]), 1);
    $pdf->Cell(30, 8, utf8_decode($fila["Nombres"]), 1);
    $pdf->Cell(30, 8, utf8_decode($fila["Apellidos"]), 1);
    $pdf->Cell(25, 8, utf8_decode($fila["Telefono"]), 1);
    $pdf->Cell(50, 8, utf8_decode($fila["Correo_Electronico"]), 1);;
    $pdf->Cell(15, 8, utf8_decode($fila["Estado"]), 1);
    $pdf->Cell(8, 8, utf8_decode($fila["Rol"]), 1);
    $pdf->Ln();
}

$pdf->Output('D', 'usuarios.pdf');
exit(); // Asegurar que no hay más salida después del PDF
?>