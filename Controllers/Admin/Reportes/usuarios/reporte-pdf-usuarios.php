<?php
require_once '../../../lib/fpdf/fpdf.php';
require_once "../../../../Models/Admin/models-usuarios.php";
session_start();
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
        $this->Cell(0, 10, 'Reporte de Programas Curriculares', 0, 1, 'C');
        $this->Ln(5);

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(20, 10, 'Tipo', 1);
        $this->Cell(20, 10, 'Identificacion', 1);
        $this->Cell(20, 10, 'Nombre', 1);
        $this->Cell(20, 10, 'Apellido', 1);
        $this->Cell(20, 10, 'Fecha de nacimiento', 1);
        $this->Cell(20, 10, 'Lugar de nacimiento', 1);
        $this->Cell(20, 10, 'Nacionalidad', 1);
        $this->Cell(20, 10, 'Direccion', 1);
        $this->Cell(20, 10, 'Ciudad', 1);
        $this->Cell(20, 10, 'Departamento', 1);
        $this->Cell(20, 10, 'Telefono', 1);
        $this->Cell(20, 10, 'Correo electrónico', 1);
        $this->Cell(20, 10, 'Genero', 1);
        $this->Cell(20, 10, 'Estado', 1);
        $this->Cell(20, 10, 'Rol', 1);
        $this->Ln();
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF('L', 'mm', 'letter');
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

foreach($respuesta as $fila){
    $pdf->Cell(20, 8, utf8_decode($fila["Tipo_Identificacion"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Numero_Identificacion"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Nombres"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Apellidos"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Fecha_Nacimiento"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Lugar_Nacimiento"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Nacionalidad"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Direccion"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Ciudad"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Departamento"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Telefono"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Correo_Electronico"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Genero"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Estado_usuario"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Rol_usuario"]), 1);
    $pdf->Ln();
}

$pdf->Output('D', 'usuarios.pdf');
?>