<?php
require_once "seguridad.php";
$titulo = "Pedidos";

// UPDATE: cambiar el estado del pedido
if (isset($_POST['cambiar'])) {
    $id = (int)$_POST['id'];
    $estado = $_POST['estado'] ?? "Pendiente";
    if (in_array($estado, ["Pendiente", "Entregado"])) {
        $sql = $conexion->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $sql->bind_param("si", $estado, $id);
        $sql->execute();
    }
}

// DELETE: eliminar pedido (su detalle se borra solo por ON DELETE CASCADE)
if (isset($_POST['eliminar'])) {
    $id = (int)$_POST['eliminar'];
    $sql = $conexion->prepare("DELETE FROM pedidos WHERE id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();
}

// READ: pedidos con sus productos
$lista = $conexion->query(
  "SELECT p.id, p.nombre_cliente, p.telefono, p.direccion, p.total, p.estado, p.fecha,
          GROUP_CONCAT(CONCAT(d.cantidad, ' x ', pr.nombre) SEPARATOR ', ') AS pizzas
   FROM pedidos p
   JOIN detalle_pedido d ON d.pedido_id = p.id
   JOIN productos pr ON pr.id = d.producto_id
   GROUP BY p.id ORDER BY p.id DESC");

require_once "../encabezado.php";
include "menu.php";
?>
<h1 class="titulo">Pedidos</h1>
<div class="tabla-caja">
<table class="tabla">
  <tr><th>#</th><th>Cliente</th><th>Pizzas</th><th>Total</th><th>Estado</th><th></th></tr>
  <?php while ($p = $lista->fetch_assoc()): ?>
    <tr>
      <td><?= (int)$p['id'] ?></td>
      <td><?= e($p['nombre_cliente']) ?><br><small><?= e($p['telefono']) ?> · <?= e($p['direccion']) ?></small></td>
      <td><?= e($p['pizzas']) ?></td>
      <td>$<?= number_format($p['total'], 0) ?></td>
      <td>
        <form method="post" class="en-linea">
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <select name="estado">
            <option <?= $p['estado'] == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option <?= $p['estado'] == 'Entregado' ? 'selected' : '' ?>>Entregado</option>
          </select>
          <button class="enlace-boton" type="submit" name="cambiar" value="1">Guardar</button>
        </form>
      </td>
      <td>
        <form method="post" onsubmit="return confirm('¿Eliminar este pedido?')">
          <input type="hidden" name="eliminar" value="<?= (int)$p['id'] ?>">
          <button class="enlace-boton" type="submit">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
</table>
</div>
<?php require "../pie.php"; ?>
