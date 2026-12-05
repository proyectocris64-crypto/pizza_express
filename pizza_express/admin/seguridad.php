<?php
// Se incluye al inicio de cada página del panel: si no hay sesión, regresa al login
require_once __DIR__ . "/../conexion.php";
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
$ruta = "../";
