<?php
// Encabezado común. Cada página define $titulo (y $ruta = "../" si está en /admin)
// $clase_main = "completo" hace que la página use todo el ancho (se usa en el inicio)
require_once __DIR__ . "/conexion.php";
if (!isset($ruta)) { $ruta = ""; }
if (!isset($clase_main)) { $clase_main = ""; }

// Cantidad de productos que hay en el carrito (para la burbuja del menú)
$cantidad_carrito = isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> | Fenix Pizza</title>
  <link rel="stylesheet" href="<?= $ruta ?>css/estilos.css">
</head>
<body>
<header class="barra">
  <a class="logo" href="<?= $ruta ?>index.php">Fenix <span>Pizza</span></a>
  <nav>
    <a href="<?= $ruta ?>index.php">Inicio</a>
    <a href="<?= $ruta ?>productos.php">Menú</a>
    <a href="<?= $ruta ?>carrito.php">Carrito <span class="contador" id="contadorCarrito"<?= $cantidad_carrito > 0 ? '' : ' hidden' ?>><?= (int)$cantidad_carrito ?></span></a>
    <a href="<?= $ruta ?>contacto.php">Contacto</a>
    <?php if (isset($_SESSION['admin'])): ?>
      <a href="<?= $ruta ?>admin/dashboard.php">Panel</a>
      <a href="<?= $ruta ?>logout.php">Salir (<?= e($_SESSION['admin']) ?>)</a>
    <?php elseif (isset($_SESSION['cliente'])): ?>
      <a href="<?= $ruta ?>logout.php">Salir (<?= e($_SESSION['cliente']['usuario']) ?>)</a>
    <?php else: ?>
      <a href="<?= $ruta ?>login.php">Iniciar sesión</a>
      <a href="<?= $ruta ?>registro.php">Registrarse</a>
    <?php endif; ?>
  </nav>
</header>
<div class="tablero"></div>
<main class="contenedor <?= e($clase_main) ?>">
