<?php
require_once 'main.php';
if($_SERVER['REQUEST_METHOD'] !== 'POST'){ header('Location: ../index.php?vista=food_sales'); exit; }

$conexion = conexion();

$cliente_nombre = isset($_POST['cliente_nombre']) ? limpiar_cadena($_POST['cliente_nombre']) : 'Cliente';
$cliente_email  = isset($_POST['cliente_email']) ? limpiar_cadena($_POST['cliente_email']) : null;
$comida_id      = isset($_POST['comida_id']) ? intval($_POST['comida_id']) : 0;
$cantidad       = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;

try {
    if($cliente_email){
        $stmt = $conexion->prepare("SELECT cliente_id FROM cliente WHERE cliente_email = ? LIMIT 1");
        $stmt->execute([$cliente_email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $row = false;
    }

    if($row){
        $cliente_id = $row['cliente_id'];
    } else {
        $stmt = $conexion->prepare("INSERT INTO cliente (cliente_nombre, cliente_email) VALUES (?, ?)");
        $stmt->execute([$cliente_nombre, $cliente_email]);
        $cliente_id = $conexion->lastInsertId();
    }

    $stmt = $conexion->prepare("SELECT comida_precio, comida_stock FROM producto_comida WHERE comida_id = ?");
    $stmt->execute([$comida_id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$p){ header('Location: ../index.php?vista=food_sales&error=no_comida'); exit; }

    $precio = (float)$p['comida_precio'];
    $stock = (int)$p['comida_stock'];
    if($stock < $cantidad){ header('Location: ../index.php?vista=food_sales&error=stock'); exit; }

    $total = $precio * $cantidad;

    $stmt = $conexion->prepare("INSERT INTO venta_comida (cliente_id, comida_id, cantidad, total) VALUES (?,?,?,?)");
    $stmt->execute([$cliente_id, $comida_id, $cantidad, $total]);

    $stmt = $conexion->prepare("UPDATE producto_comida SET comida_stock = comida_stock - ? WHERE comida_id = ?");
    $stmt->execute([$cantidad, $comida_id]);

    header('Location: ../index.php?vista=food_sales&success=1');
    exit;

} catch (Exception $e){
    header('Location: ../index.php?vista=food_sales&error=exception');
    exit;
}
