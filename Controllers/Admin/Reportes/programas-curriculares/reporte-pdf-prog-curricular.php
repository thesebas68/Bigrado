<?php
require_once '../../../lib/fpdf/fpdf.php';
require_once "../../../../Models/Programa_Curricular/models-Programa_curricular.php";
session_start();
$filtros = $_SESSION['reporte_filtros'] ?? [];
// Recibir parámetros de filtro
$sedeCurri = $filtros['sedeCurri'] ?? null;
$facultadCurri = $filtros['facultadCurri'] ?? null;
$nivelFormacion = $filtros['nivelFormacion'] ?? null;



$progCurric = new Programa_curricular();
$respuesta = $progCurric->consul_Programa_Curric($sedeCurri, $facultadCurri, $nivelFormacion);

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Reporte de Programas Curriculares', 0, 1, 'C');
        $this->Ln(5);

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(50, 10, 'Nombre', 1);
        $this->Cell(20, 10, 'Sede', 1);
        $this->Cell(45, 10, 'Facultad', 1);
        $this->Cell(20, 10, 'Formacion', 1);
        $this->Cell(50, 10, 'Coordinador', 1);
        $this->Cell(25, 10, 'Telefono', 1);
        $this->Cell(50, 10, 'Correo', 1);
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
    $pdf->Cell(50, 8, utf8_decode($fila["Nombre_Programa_Curricular"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Sede_Programa_Curricular"]), 1);
    $pdf->Cell(45, 8, utf8_decode($fila["Facultad_Programa_Curricular"]), 1);
    $pdf->Cell(20, 8, utf8_decode($fila["Nivel_formacion"]), 1);
    $pdf->Cell(50, 8, utf8_decode($fila["Nombre_Coordinador_Curricular"]), 1);
    $pdf->Cell(25, 8, utf8_decode($fila["Telefono_Coordinador_Curricular"]), 1);
    $pdf->Cell(50, 8, utf8_decode($fila["Correo_Coordinador_Curricular"]), 1);
    $pdf->Ln();
}

$pdf->Output('D', 'Programas_curriculares.pdf');
?>