<?php
require_once "./php/main.php";
$conexion = conexion();
$stmt = $conexion->query("SELECT pelicula_id, pelicula_titulo, pelicula_precio_ticket, pelicula_stock_entradas FROM pelicula ORDER BY pelicula_titulo");
$peliculas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="section">
<div class="container">
  <h1 class="title">Ventas de Entradas</h1>

  <?php if(isset($_GET['success'])): ?>
    <div class="notification is-success">
      Venta registrada correctamente.
      <?php if(isset($_SESSION['nombre']) || isset($_SESSION['apellido'])): ?>
        <br><strong>Vendedor:</strong> <?php echo htmlspecialchars(($_SESSION['nombre'] ?? '').' '.($_SESSION['apellido'] ?? '')); ?>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if(isset($_GET['error'])): ?>
    <div class="notification is-danger">
      <?php
        $err = htmlspecialchars($_GET['error']);
        if($err === 'stock') echo "Error: Stock insuficiente para la cantidad solicitada.";
        elseif($err === 'no_pelicula') echo "Error: Película no encontrada.";
        elseif($err === 'exception') echo "Error: Ocurrió un error al procesar la venta.";
        else echo "Error: $err";
      ?>
    </div>
  <?php endif; ?>

  <form action="php/venta_entradas.php" method="post">
    <div class="columns">
      <div class="column">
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
          <label class="label">Teléfono (opcional)</label>
          <div class="control">
            <input class="input" type="text" name="cliente_telefono" pattern="[0-9+ ]{0,30}" maxlength="30">
          </div>
        </div>

        <div class="field">
          <label class="label">Documento (opcional)</label>
          <div class="control">
            <input class="input" type="text" name="cliente_documento" maxlength="50">
          </div>
        </div>
      </div>

      <div class="column">
        <div class="field">
          <label class="label">Película</label>
          <div class="control">
            <div class="select is-fullwidth">
              <select name="pelicula_id" required>
                <?php foreach($peliculas as $p): ?>
                  <option value="<?php echo $p['pelicula_id']; ?>"><?php echo htmlspecialchars($p['pelicula_titulo']); ?> - $<?php echo number_format($p['pelicula_precio_ticket'],2); ?> (<?php echo $p['pelicula_stock_entradas']; ?>)</option>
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

        <div class="field">
          <label class="label">Vendedor</label>
          <div class="control">
            <input class="input" type="text" value="<?php echo htmlspecialchars((isset($_SESSION['nombre'])?$_SESSION['nombre']:'').(isset($_SESSION['apellido'])?' '.$_SESSION['apellido']:'')); ?>" readonly>
          </div>
        </div>

        <div class="control mt-4">
          <button class="button is-primary">Vender</button>
        </div>
      </div>
    </div>
  </form>
</div>
</section>
