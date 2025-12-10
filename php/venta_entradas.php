<?php
require_once "../inc/session_start.php";
require_once "main.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){ header('Location: ../index.php?vista=ticket_sales'); exit; }

$conexion = conexion();

$cliente_nombre   = isset($_POST['cliente_nombre']) ? limpiar_cadena($_POST['cliente_nombre']) : 'Cliente';
$cliente_email    = isset($_POST['cliente_email']) ? limpiar_cadena($_POST['cliente_email']) : null;
$cliente_telefono = isset($_POST['cliente_telefono']) ? limpiar_cadena($_POST['cliente_telefono']) : null;
$cliente_documento= isset($_POST['cliente_documento']) ? limpiar_cadena($_POST['cliente_documento']) : null;
$pelicula_id      = isset($_POST['pelicula_id']) ? intval($_POST['pelicula_id']) : 0;
$cantidad         = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;

try {
    // Determinar cliente: primero por email (si viene), si no existe insertar nuevo cliente
    if($cliente_email){
        $stmt = $conexion->prepare("SELECT cliente_id FROM cliente WHERE cliente_email = ? LIMIT 1");
        $stmt->execute([$cliente_email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $row = false;
    }

    if($row){
        $cliente_id = $row['cliente_id'];
        // Actualizar teléfono/documento/nombre si vienen y no están vacíos (opcional)
        $updateFields = [];
        $updateParams = [];
        if($cliente_telefono !== null && $cliente_telefono !== ''){
            $updateFields[] = "cliente_telefono = ?";
            $updateParams[] = $cliente_telefono;
        }
        if($cliente_documento !== null && $cliente_documento !== ''){
            $updateFields[] = "cliente_documento = ?";
            $updateParams[] = $cliente_documento;
        }
        if($cliente_nombre !== null && $cliente_nombre !== ''){
            $updateFields[] = "cliente_nombre = ?";
            $updateParams[] = $cliente_nombre;
        }
        if(count($updateFields) > 0){
            $updateParams[] = $cliente_id;
            $sql = "UPDATE cliente SET ".implode(", ", $updateFields)." WHERE cliente_id = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute($updateParams);
        }
    } else {
        // Insertar nuevo cliente (si no se dio email, aún así insertamos con email NULL)
        $stmt = $conexion->prepare("INSERT INTO cliente (cliente_nombre, cliente_email, cliente_telefono, cliente_documento) VALUES (?, ?, ?, ?)");
        $stmt->execute([$cliente_nombre, $cliente_email, $cliente_telefono, $cliente_documento]);
        $cliente_id = $conexion->lastInsertId();
    }

    // Obtener precio y stock de la película
    $stmt = $conexion->prepare("SELECT pelicula_precio_ticket, pelicula_stock_entradas FROM pelicula WHERE pelicula_id = ?");
    $stmt->execute([$pelicula_id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$p){ header('Location: ../index.php?vista=ticket_sales&error=no_pelicula'); exit; }

    $precio = (float)$p['pelicula_precio_ticket'];
    $stock = (int)$p['pelicula_stock_entradas'];
    if($stock < $cantidad){ header('Location: ../index.php?vista=ticket_sales&error=stock'); exit; }

    $total = $precio * $cantidad;

    // Registrar venta incluyendo usuario (vendedor) desde la sesión
    $usuario_id = isset($_SESSION['id']) ? intval($_SESSION['id']) : null;

    $stmt = $conexion->prepare("INSERT INTO venta_entrada (cliente_id, pelicula_id, cantidad, total, usuario_id) VALUES (?,?,?,?,?)");
    $stmt->execute([$cliente_id, $pelicula_id, $cantidad, $total, $usuario_id]);

    // Descontar stock
    $stmt = $conexion->prepare("UPDATE pelicula SET pelicula_stock_entradas = pelicula_stock_entradas - ? WHERE pelicula_id = ?");
    $stmt->execute([$cantidad, $pelicula_id]);

    header('Location: ../index.php?vista=ticket_sales&success=1');
    exit;

} catch (Exception $e){
    header('Location: ../index.php?vista=ticket_sales&error=exception');
    exit;
}
