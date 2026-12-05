<?php
require_once "conexion.php";   // inicia la sesión
$titulo = "Carrito";
$error = "";
$exito = "";

// El carrito se guarda en la sesión: [id_producto => cantidad]
if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }

// Agregar un producto (solo si existe en la base de datos)
if (isset($_POST['agregar'])) {
    $id = (int)$_POST['agregar'];
    $existe = $conexion->prepare("SELECT id FROM productos WHERE id = ?");
    $existe->bind_param("i", $id);
    $existe->execute();
    if ($existe->get_result()->num_rows > 0) {
        $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + 1;
    }
    // Si la petición viene de JavaScript (menú), solo se responde la cantidad total, sin cambiar de página
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? "") == "fetch") {
        header("Content-Type: application/json");
        echo json_encode(["items" => array_sum($_SESSION['carrito'])]);
        exit;
    }
    header("Location: carrito.php");
    exit;
}

// Quitar uno de un producto (si llega a 0, se elimina de la lista)
if (isset($_POST['restar'])) {
    $id = (int)$_POST['restar'];
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]--;
        if ($_SESSION['carrito'][$id] <= 0) { unset($_SESSION['carrito'][$id]); }
    }
    header("Location: carrito.php");
    exit;
}

// Eliminar un producto
if (isset($_POST['eliminar'])) {
    unset($_SESSION['carrito'][(int)$_POST['eliminar']]);
    header("Location: carrito.php");
    exit;
}

// Buscar en la base de datos los datos de cada producto del carrito
$items = [];
$total = 0;
$consulta = $conexion->prepare("SELECT id, nombre, precio FROM productos WHERE id = ?");
foreach ($_SESSION['carrito'] as $id => $cantidad) {
    $consulta->bind_param("i", $id);
    $consulta->execute();
    $p = $consulta->get_result()->fetch_assoc();
    if ($p) {
        $p['cantidad'] = $cantidad;
        $p['subtotal'] = $p['precio'] * $cantidad;
        $total += $p['subtotal'];
        $items[] = $p;
    }
}

// Finalizar pedido (CREATE de pedido)
if (isset($_POST['finalizar'])) {
    $nombre    = trim($_POST['nombre'] ?? "");
    $telefono  = trim($_POST['telefono'] ?? "");
    $direccion = trim($_POST['direccion'] ?? "");

    // Validaciones en el servidor
    if (count($items) == 0) {
        $error = "Tu carrito está vacío.";
    } elseif ($nombre == "" || strlen($nombre) > 80) {
        $error = "Escribe tu nombre (máximo 80 letras).";
    } elseif (!preg_match('/^[0-9]{10}$/', $telefono)) {
        $error = "El teléfono debe tener 10 números.";
    } elseif ($direccion == "" || strlen($direccion) > 150) {
        $error = "Escribe tu dirección (máximo 150 letras).";
    } else {
        // Guardar el pedido
        $sql = $conexion->prepare("INSERT INTO pedidos (nombre_cliente, telefono, direccion, total) VALUES (?, ?, ?, ?)");
        $sql->bind_param("sssd", $nombre, $telefono, $direccion, $total);
        $sql->execute();
        $pedido_id = $conexion->insert_id;

        // Guardar cada pizza del pedido
        $det = $conexion->prepare("INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        foreach ($items as $it) {
            $det->bind_param("iiid", $pedido_id, $it['id'], $it['cantidad'], $it['precio']);
            $det->execute();
        }

        $_SESSION['carrito'] = [];
        $items = [];
        $total = 0;
        $exito = "¡Pedido #$pedido_id registrado! Gracias por tu compra.";
    }
}

require_once "encabezado.php";
?>
<h1 class="titulo">Tu Carrito</h1>

<?php if ($error): ?><p class="mensaje error"><?= e($error) ?></p><?php endif; ?>
<?php if ($exito): ?><p class="mensaje ok"><?= e($exito) ?></p><?php endif; ?>

<?php if (count($items) > 0): ?>
  <div class="tabla-caja">
  <table class="tabla">
    <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?= e($it['nombre']) ?></td>
        <td>$<?= number_format($it['precio'], 0) ?></td>
        <td>
          <div class="cantidad-ctl">
            <form method="post"><input type="hidden" name="restar" value="<?= (int)$it['id'] ?>"><button class="mas-menos" type="submit" aria-label="Quitar uno">−</button></form>
            <span><?= (int)$it['cantidad'] ?></span>
            <form method="post"><input type="hidden" name="agregar" value="<?= (int)$it['id'] ?>"><button class="mas-menos" type="submit" aria-label="Agregar uno">+</button></form>
          </div>
        </td>
        <td>$<?= number_format($it['subtotal'], 0) ?></td>
        <td>
          <form method="post">
            <input type="hidden" name="eliminar" value="<?= (int)$it['id'] ?>">
            <button class="enlace-boton" type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  </div>
  <p class="total">Total: $<?= number_format($total, 0) ?></p>

  <form method="post" class="formulario form-pedido">
    <input type="text" name="nombre" placeholder="Tu nombre" maxlength="80" required value="<?= e($_SESSION['cliente']['nombre'] ?? "") ?>">
    <input type="text" name="telefono" placeholder="Teléfono (10 números)" maxlength="10" required value="<?= e($_SESSION['cliente']['telefono'] ?? "") ?>">
    <input type="text" name="direccion" placeholder="Dirección de entrega" maxlength="150" required>
    <button class="boton" type="submit" name="finalizar" value="1">Finalizar Pedido</button>
  </form>
<?php elseif (!$exito): ?>
  <p class="centrado">Tu carrito está vacío. Elige una pizza del menú.</p>
<?php endif; ?>

<p><a class="enlace" href="productos.php">← Seguir Comprando</a></p>
<?php require "pie.php"; ?>
