<?php
require_once "seguridad.php";
$titulo = "Productos";
$error = "";
$mensaje = "";

// CREATE y UPDATE: guardar producto
if (isset($_POST['guardar'])) {
    $id     = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? "");
    $descripcion = trim($_POST['descripcion'] ?? "");
    $categoria   = $_POST['categoria'] ?? "";
    $precio = $_POST['precio'] ?? "";
    $imagen = $_POST['imagen'] ?? "";

    if ($nombre == "" || strlen($nombre) > 60) {
        $error = "El nombre es obligatorio (máximo 60 letras).";
    } elseif ($descripcion == "" || strlen($descripcion) > 200) {
        $error = "La descripción (ingredientes) es obligatoria (máximo 200 letras).";
    } elseif (!array_key_exists($categoria, $categorias)) {
        $error = "Elige una categoría de la lista.";
    } elseif (!is_numeric($precio) || $precio <= 0) {
        $error = "El precio debe ser un número mayor que 0.";
    } elseif (!array_key_exists($imagen, $imagenes_permitidas)) {
        $error = "Elige una imagen de la lista.";
    } else {
        if ($id == 0) {
            $sql = $conexion->prepare("INSERT INTO productos (nombre, descripcion, categoria, precio, imagen) VALUES (?, ?, ?, ?, ?)");
            $sql->bind_param("sssds", $nombre, $descripcion, $categoria, $precio, $imagen);
            $mensaje = "Producto agregado.";
        } else {
            $sql = $conexion->prepare("UPDATE productos SET nombre = ?, descripcion = ?, categoria = ?, precio = ?, imagen = ? WHERE id = ?");
            $sql->bind_param("sssdsi", $nombre, $descripcion, $categoria, $precio, $imagen, $id);
            $mensaje = "Producto actualizado.";
        }
        $sql->execute();
    }
}

// DELETE: eliminar producto
if (isset($_POST['eliminar'])) {
    $id = (int)$_POST['eliminar'];
    try {
        $sql = $conexion->prepare("DELETE FROM productos WHERE id = ?");
        $sql->bind_param("i", $id);
        $sql->execute();
        $mensaje = "Producto eliminado.";
    } catch (mysqli_sql_exception $ex) {
        // Si el producto ya está en algún pedido, MySQL no deja borrarlo
        $error = "No se puede eliminar: el producto ya forma parte de un pedido.";
    }
}

// Si se presionó "Editar", cargar los datos en el formulario
$editar = ['id' => 0, 'nombre' => '', 'descripcion' => '', 'categoria' => 'Las Favoritas de la Casa', 'precio' => '', 'imagen' => 'pizza_especial.svg'];
if (isset($_GET['editar'])) {
    $sql = $conexion->prepare("SELECT id, nombre, descripcion, categoria, precio, imagen FROM productos WHERE id = ?");
    $id = (int)$_GET['editar'];
    $sql->bind_param("i", $id);
    $sql->execute();
    $fila = $sql->get_result()->fetch_assoc();
    if ($fila) { $editar = $fila; }
}

// READ: lista de productos
$lista = $conexion->query("SELECT id, nombre, categoria, precio FROM productos ORDER BY id");

require_once "../encabezado.php";
include "menu.php";
?>
<h1 class="titulo">Productos</h1>
<?php if ($error): ?><p class="mensaje error"><?= e($error) ?></p><?php endif; ?>
<?php if ($mensaje): ?><p class="mensaje ok"><?= e($mensaje) ?></p><?php endif; ?>

<form method="post" class="formulario">
  <input type="hidden" name="id" value="<?= (int)$editar['id'] ?>">
  <input type="text" name="nombre" placeholder="Nombre del producto" maxlength="60" value="<?= e($editar['nombre']) ?>" required>
  <textarea name="descripcion" placeholder="Ingredientes o descripción" maxlength="200" rows="3" required><?= e($editar['descripcion']) ?></textarea>
  <select name="categoria">
    <?php foreach ($categorias as $nombre_categoria => $etiqueta): ?>
      <option value="<?= e($nombre_categoria) ?>" <?= $editar['categoria'] == $nombre_categoria ? 'selected' : '' ?>><?= e($nombre_categoria) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="number" name="precio" placeholder="Precio" step="0.01" min="1" value="<?= e($editar['precio']) ?>" required>
  <select name="imagen">
    <?php foreach ($imagenes_permitidas as $archivo => $nombre_imagen): ?>
      <option value="<?= e($archivo) ?>" <?= $editar['imagen'] == $archivo ? 'selected' : '' ?>>Imagen: <?= e($nombre_imagen) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="boton" type="submit" name="guardar" value="1"><?= $editar['id'] ? 'Guardar cambios' : 'Agregar producto' ?></button>
</form>

<div class="tabla-caja">
<table class="tabla">
  <tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Acciones</th></tr>
  <?php while ($p = $lista->fetch_assoc()): ?>
    <tr>
      <td><?= (int)$p['id'] ?></td>
      <td><?= e($p['nombre']) ?></td>
      <td><?= e($p['categoria']) ?></td>
      <td>$<?= number_format($p['precio'], 0) ?></td>
      <td class="acciones">
        <a class="enlace" href="productos.php?editar=<?= (int)$p['id'] ?>">Editar</a>
        <form method="post" onsubmit="return confirm('¿Eliminar este producto?')">
          <input type="hidden" name="eliminar" value="<?= (int)$p['id'] ?>">
          <button class="enlace-boton" type="submit">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
</table>
</div>
<?php require "../pie.php"; ?>
