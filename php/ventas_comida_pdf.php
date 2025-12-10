<?php
// php/ventas_comida_pdf.php
// Generador de PDF de ventas de comida (sin salida previa)

require_once __DIR__ . '/main.php';
require_once __DIR__ . '/../pdf/fpdf.php';

$conexion = conexion();

$sql = "SELECT v.*, c.cliente_nombre, pc.comida_nombre
        FROM venta_comida v
        LEFT JOIN cliente c ON v.cliente_id = c.cliente_id
        LEFT JOIN producto_comida pc ON v.comida_id = pc.comida_id
        ORDER BY v.fecha DESC";

$stmt = $conexion->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Generar PDF
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Reporte de Ventas de Comida',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Ln(4);

$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(12,8,'ID',1,0,'C',true);
$pdf->Cell(70,8,'Cliente',1,0,'L',true);
$pdf->Cell(60,8,'Producto',1,0,'L',true);
$pdf->Cell(20,8,'Cant.',1,0,'C',true);
$pdf->Cell(30,8,'Total',1,1,'R',true);

$pdf->SetFont('Arial','',9);
foreach($rows as $r){
    $pdf->Cell(12,8,$r['venta_id'],1,0,'C');
    $pdf->Cell(70,8,utf8_decode(substr($r['cliente_nombre'],0,40)),1,0);
    $pdf->Cell(60,8,utf8_decode(substr($r['comida_nombre'],0,35)),1,0);
    $pdf->Cell(20,8,(int)$r['cantidad'],1,0,'C');
    $pdf->Cell(30,8,number_format($r['total'],2),1,1,'R');
}

$pdf->Output('I','ventas_comida.pdf');
exit;
