<?php
require_once "conexion.php";
$titulo = "Registro";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nombre   = trim($_POST['nombre'] ?? "");
    $telefono = trim($_POST['telefono'] ?? "");
    $usuario  = trim($_POST['usuario'] ?? "");
    $clave    = $_POST['clave'] ?? "";

    if ($nombre == "" || strlen($nombre) > 80) {
        $error = "Escribe tu nombre (máximo 80 letras).";
    } elseif (!preg_match('/^[0-9]{10}$/', $telefono)) {
        $error = "El teléfono debe tener 10 números.";
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $usuario)) {
        $error = "Usuario: 3 a 30 letras, números o guion bajo.";
    } elseif (strlen($clave) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        $existe = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $existe->bind_param("s", $usuario);
        $existe->execute();
        if ($existe->get_result()->num_rows > 0) {
            $error = "Ese usuario ya existe, elige otro.";
        } else {
            $hash = password_hash($clave, PASSWORD_DEFAULT);
            $sql = $conexion->prepare("INSERT INTO usuarios (usuario, clave, nombre, telefono, rol) VALUES (?, ?, ?, ?, 'cliente')");
            $sql->bind_param("ssss", $usuario, $hash, $nombre, $telefono);
            $sql->execute();
            $_SESSION['cliente'] = ["usuario" => $usuario, "nombre" => $nombre, "telefono" => $telefono];
            header("Location: index.php");
            exit;
        }
    }
}

require_once "encabezado.php";
?>
<h1 class="titulo">Crear Cuenta</h1>
<?php if ($error): ?><p class="mensaje error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="formulario">
  <input type="text" name="nombre" placeholder="Nombre completo" maxlength="80" required value="<?= e($_POST['nombre'] ?? "") ?>">
  <input type="text" name="telefono" placeholder="Teléfono (10 números)" maxlength="10" required value="<?= e($_POST['telefono'] ?? "") ?>">
  <input type="text" name="usuario" placeholder="Usuario" maxlength="30" required value="<?= e($_POST['usuario'] ?? "") ?>">
  <input type="password" name="clave" placeholder="Contraseña (mínimo 6)" required>
  <button class="boton" type="submit">Registrarme</button>
</form>
<p style="text-align:center">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
<?php require "pie.php"; ?>
