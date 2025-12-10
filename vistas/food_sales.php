<?php
require_once "./php/main.php";

$conexion = conexion();
$stmt = $conexion->query("SELECT comida_id, comida_nombre, comida_precio, comida_stock FROM producto_comida ORDER BY comida_nombre");
$comidas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="section">
<div class="container">
  <h1 class="title">Ventas de Comida</h1>

  <?php if(isset($_GET['success'])): ?>
    <div class="notification is-success">Venta registrada correctamente.</div>
  <?php endif; ?>
  <?php if(isset($_GET['error'])): ?>
    <div class="notification is-danger">Error: <?php echo htmlspecialchars($_GET['error']); ?></div>
  <?php endif; ?>

  <form action="php/venta_comida.php" method="post">
    <div class="field">
      <label class="label">Cliente (nombre)</label>
      <div class="control">
        <input class="input" type="text" name="cliente_nombre" required>
      </div>
    </div>

    <div class="field">
      <label class="label">Email (opcional)</label>
      <div class="control">
        <input class="input" type="email" name="cliente_email">
      </div>
    </div>

    <div class="field">
      <label class="label">Producto de comida</label>
      <div class="control">
        <div class="select">
          <select name="comida_id" required>
            <?php foreach($comidas as $c): ?>
              <option value="<?php echo $c['comida_id']; ?>"><?php echo htmlspecialchars($c['comida_nombre']); ?> - $<?php echo number_format($c['comida_precio'],2); ?> (<?php echo $c['comida_stock']; ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <div class="field">
      <label class="label">Cantidad</label>
      <div class="control">
        <input class="input" type="number" name="cantidad" value="1" min="1" required>
      </div>
    </div>

    <div class="control">
      <button class="button is-primary">Vender</button>
    </div>
  </form>
</div>
</section>
