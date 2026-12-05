<?php
$titulo = "Inicio";
$clase_main = "completo";   // el inicio usa todo el ancho de la pantalla
require_once "encabezado.php";

// READ: productos que se muestran en el inicio (se leen de la base de datos)
$favoritas = $conexion->query("SELECT id, nombre, descripcion, precio, imagen FROM productos WHERE categoria = 'Las Favoritas de la Casa' ORDER BY id");
$paquetes  = $conexion->query("SELECT id, nombre, descripcion, precio FROM productos WHERE categoria = 'Paquetes para Compartir' ORDER BY precio DESC LIMIT 3");
$entradas  = $conexion->query("SELECT id, nombre, descripcion, precio FROM productos WHERE categoria = 'Entradas y Complementos' ORDER BY id");
?>
<!-- Portada con foto -->
<section class="heroe">
  <div class="heroe-texto">
    <span class="etiqueta">Deliciosa y caliente</span>
    <h1>Fenix <em>Pizza</em></h1>
    <p>Especialidades artesanales, paquetes familiares y complementos recién horneados.</p>
    <div class="botones">
      <a class="boton" href="productos.php">Ver menú</a>
      <a class="boton boton-claro" href="carrito.php">Mi carrito</a>
    </div>
  </div>
  <div class="heroe-foto" style="background-image: url('img/foto_margherita.jpg')" role="img" aria-label="Pizza artesanal con albahaca y mozzarella"></div>
</section>

<!-- Cifras del menú -->
<div class="cifras">
  <div><span class="cifra rojo">18</span>Especialidades de pizza</div>
  <div><span class="cifra naranja">$189</span>Precio único por especialidad</div>
  <div><span class="cifra">6</span>Paquetes para compartir</div>
</div>

<!-- Favoritas de la casa -->
<section class="seccion">
  <span class="etiqueta-menu">Insignia Fénix</span>
  <h2 class="categoria">Las Favoritas de la Casa</h2>
  <div class="catalogo">
    <?php while ($p = $favoritas->fetch_assoc()): ?>
      <article class="tarjeta tarjeta-menu">
        <img src="img/<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>">
        <h3><?= e($p['nombre']) ?></h3>
        <p class="ingredientes"><?= e($p['descripcion']) ?></p>
        <p class="precio">$<?= number_format($p['precio'], 0) ?></p>
        <form method="post" action="carrito.php" class="form-agregar">
          <input type="hidden" name="agregar" value="<?= (int)$p['id'] ?>">
          <button class="boton" type="submit">Agregar</button>
        </form>
      </article>
    <?php endwhile; ?>
  </div>
  <p class="centrado"><a class="enlace" href="productos.php">Ver todo el menú →</a></p>
</section>

<!-- Paquetes -->
<section class="banda-oscura">
  <div class="banda-interior">
    <span class="etiqueta-menu etiqueta-naranja">Combos y promociones</span>
    <h2>Paquetes para compartir</h2>
    <ul class="lista-paquetes">
      <?php while ($p = $paquetes->fetch_assoc()): ?>
        <li>
          <div><strong><?= e($p['nombre']) ?></strong><span><?= e($p['descripcion']) ?></span></div>
          <b>$<?= number_format($p['precio'], 0) ?></b>
        </li>
      <?php endwhile; ?>
    </ul>
    <a class="boton boton-naranja" href="productos.php#paquetes">Ver los 6 paquetes</a>
  </div>
</section>

<!-- Entradas con foto -->
<section class="seccion dos-col">
  <img class="foto-redonda" src="img/foto_alitas.jpg" alt="Alitas bañadas en salsa con papas a la francesa">
  <div>
    <span class="etiqueta-menu">Para acompañar</span>
    <h2 class="categoria">Entradas y Complementos</h2>
    <?php while ($p = $entradas->fetch_assoc()): ?>
      <div class="fila-entrada">
        <div><strong><?= e($p['nombre']) ?></strong><span><?= e($p['descripcion']) ?></span></div>
        <b>$<?= number_format($p['precio'], 0) ?></b>
      </div>
    <?php endwhile; ?>
    <a class="boton" href="productos.php#entradas">Pedir ahora</a>
  </div>
</section>

<!-- Llamada final -->
<section class="banda-roja">
  <h2>¡Haz tu pedido hoy!</h2>
  <p>Llámanos al <a href="tel:+527717163189">771 716 3189</a> o <a href="tel:+527713854328">771 385 4328</a>, o arma tu pedido en línea.</p>
  <a class="boton boton-claro" href="productos.php">Ver menú</a>
</section>
<?php require "pie.php"; ?>
