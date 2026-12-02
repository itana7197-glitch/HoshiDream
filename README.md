# Hoshi Dream

Tienda en PHP + MySQL (XAMPP).

## Instalación
1. Inicia **Apache** y **MySQL** en XAMPP.
2. En phpMyAdmin (http://localhost/phpmyadmin) importa `database/hoshidream.sql`.
   (Si ya la habías importado, vuelve a importarla: reemplaza los productos por los nuevos.)
3. Copia la carpeta del proyecto a `C:\xampp\htdocs\HoshiDream` y abre http://localhost/HoshiDream/
   (con Five Server también funciona si abres la carpeta que contiene `index.php`).

## Personalizar
- `config/config.php`: datos de MySQL, dirección, teléfono, WhatsApp, horarios, **coordenadas del mapa** y usuario/contraseña del administrador.
- **Agregar fotos:** entra a `admin.php` (usuario y contraseña en `config/config.php`), elige **Editar** en un producto y sube la foto. También puedes **agregar productos nuevos** y eliminarlos.
- Las fotos se guardan en la carpeta `uploads/`.

## Cambiar los emojis por imágenes
Los emojis de la página (categorías, beneficios, carrito, ubicación, etc.) se pueden reemplazar por tus propias imágenes
**sin tocar el código**: guarda la imagen en la carpeta `img/icons/` con el nombre de abajo (PNG, WEBP, JPG, SVG o GIF).
Si el archivo existe se muestra la imagen; si no, se muestra el emoji.

| Archivo en `img/icons/` | Dónde aparece |
|---|---|
| `figuras.png`, `manga.png`, `ropa.png`, `accesorios.png` | Categorías (inicio, catálogo) |
| `ofertas.png` | Ofertas |
| `envios.png`, `pago.png`, `regalo.png`, `tienda.png` | Franja de beneficios |
| `carrito.png`, `buscar.png`, `ubicacion.png` | Menú, botones y mapa |
| `telefono.png`, `correo.png`, `horario.png` | Contacto y pie de página |
| `pago-tarjeta.png`, `pago-transferencia.png`, `pago-efectivo.png` | Formas de pago |
| `whatsapp.png` | Botón flotante |

Los emojis de **cada producto** se cambian por foto desde `admin.php` (Editar > Foto del producto).
Para usar un icono nuevo en otro lugar: `<?= icon('mi-icono', '⭐') ?>` (nombre del archivo sin extensión y emoji de respaldo).

## Imágenes de la marca
`img/logo.png` (logo), `img/favicon.png` (icono de pestaña), `img/chibi-rosa.png` y `img/chibi-amarilla.png` (personajes).
Puedes reemplazarlos con otros archivos del mismo nombre.

## Cómo abrir el sitio (importante)
La forma más fácil: haz doble clic en `iniciar.bat` (usa el servidor de PHP de XAMPP en http://localhost:8000/). Si algo falla, abre `diagnostico.php`.
El administrador entra por `admin.php` (usuario y contraseña en `config/config.php`), no por `login.php`.

Abre **http://localhost/HoshiDream/** (Apache de XAMPP encendido). No uses Five Server / Live Server (puerto 5500):
no ejecuta PHP completo y puede fallar el login, el carrito y los formularios.

## Respaldo de productos
Cada vez que guardas o eliminas un producto en `admin.php`, se actualiza automáticamente `respaldo/productos.json` (y se crea una copia con fecha).
También hay botones **Guardar respaldo** y **Restaurar respaldo** en el admin. Las fotos están en `uploads/`: copia `respaldo/` y `uploads/` juntas.
**No vuelvas a importar `database/hoshidream.sql` sin respaldar antes** (borra los productos); si pasa, usa **Restaurar respaldo**.

## Fotos permanentes (importante)
- `database/hoshidream.sql` y `respaldo/productos.json` ya traen cada producto ligado a su foto de `uploads/`. Al importar el SQL o restaurar el respaldo, las fotos vuelven solas.
- Para llevar el sitio a otra computadora o a un hosting copia SIEMPRE estas carpetas juntas: `uploads/`, `respaldo/` y `database/`.
- Cada computadora tiene su propia base de datos MySQL y su propia carpeta `uploads/`. Para que todos vean las mismas fotos, el sitio debe estar publicado en UN solo servidor (hosting con PHP + MySQL) y el admin debe subir las fotos desde ahí.
- Evita hostings que borran los archivos al reiniciar (Render/Heroku gratis): ahí `uploads/` no es permanente.

- `database/imagenes_productos.json` liga cada producto (por nombre) con su foto de `uploads/`: aunque la base no tenga la foto, el sitio muestra la imagen del personaje. Si agregas un producto nuevo, sube su foto desde `admin.php`.

## Usuarios y reporte de fallas
- **Admin → Usuarios:** `usuarios.php` (o el botón 👥 Usuarios en `admin.php`) muestra los usuarios registrados con buscador y paginación. Nunca muestra contraseñas.
- **Usuarios → Reportar una falla:** con la sesión iniciada, `reportar.php` (enlace "Reportar falla" en el menú y "Reportar una falla" en el pie). Máximo 5 reportes por hora por usuario.
- **Admin → Fallas:** `fallas.php` (botón 🐞 Fallas en `admin.php`) lista los reportes, permite filtrarlos, cambiar su estado (Nuevo / En revisión / Resuelto) y eliminarlos.
- La tabla `bug_reports` se crea sola la primera vez; también está en `hoshidream.sql` y en `database/fallas_reportadas.sql`.
