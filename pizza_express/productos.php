<?php
$titulo = "Menú";
$clase_main = "ancho";
require_once "encabezado.php";

// READ: consultar todos los productos y agruparlos por categoría
$resultado = $conexion->query("SELECT id, nombre, descripcion, categoria, precio, imagen FROM productos ORDER BY id");
$por_categoria = [];
while ($p = $resultado->fetch_assoc()) {
    $por_categoria[$p['categoria']][] = $p;
}
// Ancla de cada sección (para los botones de arriba y para los enlaces #paquetes y #entradas)
$anclas = [
    "Las Favoritas de la Casa" => "favoritas", "Sabores Mexicanos" => "mexicanos", "Para Amantes de la Carne" => "carne",
    "Tropicales, Frescas y del Mar" => "tropicales", "Variedades Adicionales" => "adicionales",
    "Paquetes para Compartir" => "paquetes", "Entradas y Complementos" => "entradas",
];
?>
<h1 class="titulo">Nuestro Menú</h1>
<p class="subtitulo-menu">Especialidades artesanales, paquetes familiares y complementos recién horneados.</p>

<!-- Buscador: jQuery (js/funciones.js) esconde los productos que no coincidan con lo que escribes -->
<div class="buscador">
  <input type="search" id="buscar" placeholder="Buscar pizza o ingrediente (ej. jalapeño, pastor, piña...)" aria-label="Buscar en el menú" autocomplete="off">
</div>
<p id="sinResultados" class="mensaje error" style="display:none">No encontramos productos con esa búsqueda.</p>

<!-- Botones para saltar a cada sección -->
<nav class="chips" aria-label="Secciones del menú">
  <?php foreach ($categorias as $nombre_categoria => $etiqueta): ?>
    <?php if (!empty($por_categoria[$nombre_categoria])): ?>
      <a href="#<?= e($anclas[$nombre_categoria] ?? '') ?>"><?= e($nombre_categoria) ?></a>
    <?php endif; ?>
  <?php endforeach; ?>
</nav>

<?php foreach ($categorias as $nombre_categoria => $etiqueta): ?>
  <?php if (!empty($por_categoria[$nombre_categoria])): ?>
    <section class="seccion-menu" id="<?= e($anclas[$nombre_categoria] ?? '') ?>">
      <div class="cabeza-seccion">
        <div>
          <span class="etiqueta-menu"><?= e($etiqueta) ?></span>
          <h2 class="categoria"><?= e($nombre_categoria) ?></h2>
          <?php if ($nombre_categoria == "Las Favoritas de la Casa"): ?>
            <p class="nota-categoria">Todas las variedades individuales a $189.</p>
          <?php endif; ?>
        </div>
        <?php if (isset($fotos_categoria[$nombre_categoria])): ?>
          <img class="foto-categoria" src="img/<?= e($fotos_categoria[$nombre_categoria]) ?>" alt="<?= e($nombre_categoria) ?>" loading="lazy">
        <?php endif; ?>
      </div>

      <div class="catalogo">
        <?php foreach ($por_categoria[$nombre_categoria] as $p): ?>
          <article class="tarjeta tarjeta-menu">
            <img src="img/<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>" loading="lazy">
            <h3><?= e($p['nombre']) ?></h3>
            <p class="ingredientes"><?= e($p['descripcion']) ?></p>
            <p class="precio">$<?= number_format($p['precio'], 0) ?></p>
            <form method="post" action="carrito.php" class="form-agregar">
              <input type="hidden" name="agregar" value="<?= (int)$p['id'] ?>">
              <button class="boton" type="submit">Agregar</button>
            </form>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
<?php endforeach; ?>

<p><a class="enlace" href="index.php">← Volver al inicio</a></p>
<?php require "pie.php"; ?>
