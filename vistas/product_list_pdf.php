<?php
// vistas/product_list_pdf.php
require_once __DIR__ . "/../pdf/fpdf.php";
require_once __DIR__ . "/../php/main.php";

$conexion = conexion(); // PDO expected

// Decidir tipo: 'pelicula' o 'producto' (por defecto productos de comida)
$type = (isset($_GET['type']) && $_GET['type'] === 'pelicula') ? 'pelicula' : 'producto';

// Preparar consulta según tipo
$rows = [];
try {
    if($type === 'pelicula'){
        // Aseguramos que la tabla exista
        $check = $conexion->query("SHOW TABLES LIKE 'pelicula'");
        if($check->rowCount() === 0){
            throw new Exception("La tabla 'pelicula' no existe en la base de datos.");
        }

        $sql = "SELECT p.pelicula_id AS id,
                       p.pelicula_codigo AS codigo,
                       p.pelicula_titulo AS nombre,
                       p.pelicula_stock_entradas AS stock,
                       p.pelicula_precio_ticket AS precio,
                       p.pelicula_foto AS foto,
                       c.categoria_nombre AS categoria
                FROM pelicula p
                LEFT JOIN categoria c ON p.categoria_id = c.categoria_id
                ORDER BY p.pelicula_titulo ASC";
        $stmt = $conexion->query($sql);
        if($stmt) $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $imgFolder = realpath(__DIR__ . '/../img/pelicula');
        $defaultFile = realpath(__DIR__ . '/../img/pelicula.png');
    } else {
        // Productos (comida) - tabla producto_comida
        $check = $conexion->query("SHOW TABLES LIKE 'producto_comida'");
        if($check->rowCount() === 0){
            throw new Exception("La tabla 'producto_comida' no existe en la base de datos.");
        }

        $sql = "SELECT pc.comida_id AS id,
                       pc.comida_codigo AS codigo,
                       pc.comida_nombre AS nombre,
                       pc.comida_stock AS stock,
                       pc.comida_precio AS precio,
                       pc.comida_foto AS foto,
                       '' AS categoria
                FROM producto_comida pc
                ORDER BY pc.comida_nombre ASC";
        $stmt = $conexion->query($sql);
        if($stmt) $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $imgFolder = realpath(__DIR__ . '/../img/producto');
        $defaultFile = realpath(__DIR__ . '/../img/producto.png');
    }

} catch (Exception $e){
    // Mensaje amigable en PDF si algo falla
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,10, 'Error: ' . $e->getMessage(), 0,1,'L');
    $pdf->Output('I','error.pdf');
    exit;
}

// Normalizar rutas de imagen
if($imgFolder !== false) $imgFolder .= DIRECTORY_SEPARATOR;
else $imgFolder = __DIR__ . '/../img/' . ($type === 'pelicula' ? 'pelicula' : 'producto') . DIRECTORY_SEPARATOR;
if($defaultFile === false) $defaultFile = $imgFolder . ( $type === 'pelicula' ? 'pelicula.png' : 'producto.png' );

// Clase PDF
class PDF extends FPDF {
    private $title;
    function __construct($title='Listado'){
        parent::__construct();
        $this->title = $title;
    }
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,$this->title,0,1,'C');
        $this->Ln(3);
        $this->SetFont('Arial','B',10);
        $this->SetFillColor(230,230,230);
        $this->Cell(22,10,'Foto',1,0,'C',true);
        $this->Cell(30,10,'Codigo',1,0,'C',true);
        $this->Cell(70,10,'Nombre',1,0,'C',true);
        $this->Cell(45,10,'Categoria',1,0,'C',true);
        $this->Cell(18,10,'Stock',1,0,'C',true);
        $this->Cell(25,10,'Precio',1,1,'C',true);
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$title = ($type === 'pelicula') ? 'Listado de Películas' : 'Listado de Productos';
$pdf = new PDF($title);
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

// Render filas
if(count($rows) > 0){
    foreach($rows as $row){
        $codigo = $row['codigo'] ?? '';
        $nombre = $row['nombre'] ?? '';
        $categoria = $row['categoria'] ?? '';
        $stock = $row['stock'] ?? '';
        $precio = $row['precio'] ?? '';
        $foto = $row['foto'] ?? '';

        $cellHeight = 25;
        $y = $pdf->GetY();
        $x = $pdf->GetX();

        $pdf->Cell(22,$cellHeight,'',1,0,'C');

        // determinar ruta de imagen en servidor
        $imgPath = '';
        if(!empty($foto)){
            $candidate = $imgFolder . $foto;
            if(file_exists($candidate)) $imgPath = $candidate;
        }
        if($imgPath === '' && file_exists($defaultFile)) $imgPath = $defaultFile;

        if($imgPath !== ''){
            $pdf->Image($imgPath, $x + 1, $y + 1, 20, $cellHeight - 2);
        }

        $pdf->Cell(30,$cellHeight,utf8_decode($codigo),1,0,'C');
        $pdf->Cell(70,$cellHeight,utf8_decode($nombre),1,0,'L');
        $pdf->Cell(45,$cellHeight,utf8_decode($categoria),1,0,'L');
        $pdf->Cell(18,$cellHeight,utf8_decode((string)$stock),1,0,'C');
        $pdf->Cell(25,$cellHeight,utf8_decode((string)$precio),1,1,'R');
    }
} else {
    $pdf->Cell(0,8,'No hay registros para mostrar',1,1,'C');
}

$pdf->Output('I', ($type === 'pelicula' ? 'peliculas.pdf' : 'productos.pdf'));
exit;
?>