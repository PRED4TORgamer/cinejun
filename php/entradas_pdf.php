<?php
require_once __DIR__ . '/main.php';
require_once __DIR__ . '/../pdf/fpdf.php';

$conexion = conexion();

// Consulta: trae cliente, película y vendedor para todas las ventas
$sql = "SELECT v.*, 
               c.cliente_nombre, c.cliente_email, c.cliente_telefono, c.cliente_documento,
               p.pelicula_titulo,
               u.usuario_nombre, u.usuario_apellido
        FROM venta_entrada v
        LEFT JOIN cliente c ON v.cliente_id = c.cliente_id
        LEFT JOIN pelicula p ON v.pelicula_id = p.pelicula_id
        LEFT JOIN usuario u ON v.usuario_id = u.usuario_id
        ORDER BY v.fecha DESC";

$stmt = $conexion->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcular totales
$total_ventas = 0.0;
$total_tickets = 0;
foreach ($rows as $r) {
    $total_ventas += (float)$r['total'];
    $total_tickets += (int)$r['cantidad'];
}

// Generar PDF
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Reporte de Entradas Vendidas',0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Ln(3);

// Cabecera tabla
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(12,8,'ID',1,0,'C',true);
$pdf->Cell(32,8,'Fecha',1,0,'C',true);
$pdf->Cell(46,8,'Cliente',1,0,'L',true);
$pdf->Cell(42,8,'Pelicula',1,0,'L',true);
$pdf->Cell(14,8,'Cant.',1,0,'C',true);
$pdf->Cell(20,8,'Total',1,0,'R',true);
$pdf->Cell(30,8,'Vendedor',1,1,'L',true);

// Filas
$pdf->SetFont('Arial','',9);
foreach ($rows as $r) {
    $pdf->Cell(12,7,$r['venta_id'],1,0,'C');
    $fecha = isset($r['fecha']) ? substr($r['fecha'],0,16) : '';
    $pdf->Cell(32,7,$fecha,1,0,'C');
    $cliente = trim(($r['cliente_nombre'] ?? '') . ($r['cliente_documento'] ? ' ('. $r['cliente_documento'] .')' : ''));
    $pdf->Cell(46,7,utf8_decode(substr($cliente,0,34)),1,0,'L');
    $pdf->Cell(42,7,utf8_decode(substr($r['pelicula_titulo'] ?? '',0,30)),1,0,'L');
    $pdf->Cell(14,7,(int)$r['cantidad'],1,0,'C');
    $pdf->Cell(20,7,number_format($r['total'],2),1,0,'R');
    $vendedor = trim(($r['usuario_nombre'] ?? '') . ' ' . ($r['usuario_apellido'] ?? ''));
    $pdf->Cell(30,7,utf8_decode(substr($vendedor,0,25)),1,1,'L');
}

// Totales al final
$pdf->Ln(4);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0,6,'Total tickets vendidos: ' . $total_tickets,0,1,'R');
$pdf->Cell(0,6,'Total recaudado: $' . number_format($total_ventas,2),0,1,'R');

$pdf->Output('I','entradas_vendidas.pdf');
exit;
?>
