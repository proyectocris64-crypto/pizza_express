<?php
require_once "seguridad.php";
$titulo = "Resumen";

$productos = $conexion->query("SELECT COUNT(*) AS n FROM productos")->fetch_assoc()['n'];
$pedidos   = $conexion->query("SELECT COUNT(*) AS n FROM pedidos")->fetch_assoc()['n'];
$ventas    = $conexion->query("SELECT COALESCE(SUM(total),0) AS n FROM pedidos")->fetch_assoc()['n'];

require_once "../encabezado.php";
include "menu.php";
?>
<h1 class="titulo">Panel Administrativo</h1>
<div class="catalogo">
  <div class="tarjeta"><h2><?= (int)$productos ?></h2><p>Productos</p></div>
  <div class="tarjeta"><h2><?= (int)$pedidos ?></h2><p>Pedidos</p></div>
  <div class="tarjeta"><h2>$<?= number_format($ventas, 0) ?></h2><p>Ventas</p></div>
</div>
<?php require "../pie.php"; ?>
