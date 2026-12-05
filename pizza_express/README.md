# Fenix Pizza (pizza_express)

## Integrantes del equipo y rol
| Integrante | Teléfono | Rol |
|---|---|---|
| Christian Arturo Barajas Flores | 771 670 6538 | Programador backend (PHP y SQL) |
| Ortiz Vargas Dannya | 775 235 1101 | Diseño y frontend (HTML y CSS) |
| Rodríguez Campero Elías Raziel | 771 624 5976 | Interactividad (JavaScript/jQuery), pruebas y documentación |

> Ajusta los roles si en tu equipo se repartieron distinto.

## Acceso
| Tipo | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `admin123` |
| Cliente de prueba | `cliente` | `cliente123` |
| Integrantes (clientes) | `christian`, `dannya`, `elias` | `equipo123` |

Los clientes también pueden crear su cuenta en `registro.php`.
Inicio de sesión: `login.php` (el administrador entra al panel; el cliente vuelve a la tienda con sus datos precargados en el carrito).

## URL del sitio en línea
**URL: _(pega aquí tu dominio gratuito activo, p. ej. https://tusitio.infinityfreeapp.com)_**

## Los 5 lenguajes en el sistema
1. **HTML**: estructura de todas las páginas (menú, carrito, formularios de login/registro/contacto, tablas del panel).
2. **CSS**: `css/estilos.css` da el diseño, colores, rejilla del catálogo y adaptación a celular.
3. **JavaScript (jQuery)**: `js/funciones.js` agrega al carrito sin recargar, buscador del menú, scroll suave, botón de subir y validación del pedido.
4. **PHP**: lógica del servidor: sesiones, login por rol (admin/cliente), registro con `password_hash`, carrito, pedidos y CRUD de productos.
5. **SQL (MySQL)**: `sql/pizza_express.sql` crea las tablas `productos`, `pedidos`, `detalle_pedido` y `usuarios` (con rol) y las consultas preparadas leen/escriben los datos.

## Instalación local
Ver `LEEME.txt` (XAMPP: importar `sql/pizza_express.sql` en phpMyadmin y abrir `http://localhost/pizza_express/`).
Si ya tenías la base importada, vuelve a importar el `.sql` para que se cree la nueva tabla de usuarios.
