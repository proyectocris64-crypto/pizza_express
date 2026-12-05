<?php
// Conexión a MySQL (XAMPP: usuario root, sin contraseña)
session_start();

$servidor = "localhost";
$usuario  = "root";
$clave    = "";
$base     = "pizza_express";

$conexion = new mysqli($servidor, $usuario, $clave, $base);
if ($conexion->connect_error) {
    die("Error de conexión con la base de datos.");
}
$conexion->set_charset("utf8mb4");

// Función para mostrar texto de forma segura en HTML
function e($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// Secciones del menú, en el orden en que se muestran (el texto debe ser igual al de la columna "categoria")
$categorias = [
    "Las Favoritas de la Casa"      => "Insignia Fénix",
    "Sabores Mexicanos"             => "Tradición nacional",
    "Para Amantes de la Carne"      => "Cortes y embutidos",
    "Tropicales, Frescas y del Mar" => "Dulces y frescas",
    "Variedades Adicionales"        => "Más opciones en carta",
    "Paquetes para Compartir"       => "Combos y promociones",
    "Entradas y Complementos"       => "Para acompañar",
];

// Imágenes que se pueden elegir para un producto (archivo => nombre que se muestra)
$imagenes_permitidas = [
    "pizza_especial.svg"  => "Pizza especial",
    "pizza_pepperoni.svg" => "Pizza pepperoni",
    "pizza_queso.svg"     => "Pizza de queso",
    "paquete.svg"         => "Paquete",
    "alitas.svg"          => "Alitas",
    "papas.svg"           => "Papas",
];

// Fotos reales que se muestran junto al título de algunas secciones del menú (archivo dentro de img/)
$fotos_categoria = [
    "Sabores Mexicanos"        => "foto_mexicana.jpg",
    "Para Amantes de la Carne" => "foto_pepperoni.jpg",
    "Entradas y Complementos"  => "foto_alitas.jpg",
];
