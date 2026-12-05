<?php
require_once "conexion.php";
$titulo = "Iniciar Sesión";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $usuario = trim($_POST['usuario'] ?? "");
    $clave   = $_POST['clave'] ?? "";

    $sql = $conexion->prepare("SELECT clave, rol, nombre, telefono FROM usuarios WHERE usuario = ?");
    $sql->bind_param("s", $usuario);
    $sql->execute();
    $fila = $sql->get_result()->fetch_assoc();

    // password_verify compara la contraseña escrita con el hash guardado
    if ($fila && password_verify($clave, $fila['clave'])) {
        if ($fila['rol'] == "admin") {
            $_SESSION['admin'] = $usuario;
            header("Location: admin/dashboard.php");
        } else {
            $_SESSION['cliente'] = ["usuario" => $usuario, "nombre" => $fila['nombre'], "telefono" => $fila['telefono']];
            header("Location: index.php");
        }
        exit;
    }
    $error = "Usuario o contraseña incorrectos.";
}

require_once "encabezado.php";
?>
<h1 class="titulo">Iniciar Sesión</h1>
<?php if ($error): ?><p class="mensaje error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="formulario">
  <input type="text" name="usuario" placeholder="Usuario" required>
  <input type="password" name="clave" placeholder="Contraseña" required>
  <button class="boton" type="submit">Iniciar Sesión</button>
</form>
<p style="text-align:center">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
<?php require "pie.php"; ?>
