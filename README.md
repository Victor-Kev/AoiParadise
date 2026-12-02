# AoiParadise

Tienda en línea de **mangas, figuras y coleccionables anime**, hecha con **PHP + MySQL + Bootstrap 5** y organizada con el patrón **MVC** (Modelo - Vista - Controlador). Genera comprobantes y reportes en PDF con Dompdf.

## Funciones

- Catálogo de **mangas, figuras y productos** con búsqueda, descuentos con fecha límite y control de stock.
- **Carrito de compras** y compra directa; los precios siempre se leen de la base de datos.
- Pedidos con estados: *Pendiente → Aprobado → Entregado* (o *Rechazado*, que devuelve el stock).
- Panel de **administración**: usuarios, productos, pedidos, compras, stock bajo y reportes en PDF.
- Sección de **Novedades** con reservas de juegos (con enlace a WhatsApp).
- Contraseñas con **bcrypt** (las antiguas en MD5 se convierten solas al iniciar sesión).

## Requisitos

- PHP 7.4 o superior con la extensión `mysqli` (XAMPP 8.x sirve)
- MySQL 5.7+ o MariaDB 10.3+
- [Composer](https://getcomposer.org/) (solo para instalar Dompdf; ver paso 3)

## Instalación (XAMPP)

1. Copia la carpeta del proyecto a `C:\xampp\htdocs\aoiparadise` y enciende **Apache** y **MySQL**.
2. En phpMyAdmin entra a **Importar** y elige `database/aoiparadise.sql` (crea la base `aoipadarise` con datos de ejemplo).
3. Instala Dompdf (necesario para los PDF), de una de estas dos formas:
   - con Composer, dentro de la carpeta del proyecto: `composer install`
   - o descarga [Dompdf](https://github.com/dompdf/dompdf/releases) y cópialo en `libs/dompdf` (debe existir `libs/dompdf/autoload.inc.php`)
4. Abre <http://localhost/aoiparadise/> (te lleva a `public/`).

También puedes usar el servidor de PHP: `php -S localhost:8000 -t public` y abrir <http://localhost:8000>.

### Configuración opcional

Copia `config/config.example.php` como `config/config.php` y cambia los valores (usuario y clave de MySQL, número de WhatsApp...). `config/config.php` está en `.gitignore`, así que tus datos reales nunca se suben a GitHub. Si no existe, se usan los valores de ejemplo (sirven para XAMPP con `root` sin contraseña).

## Usuarios de ejemplo

| Usuario   | Contraseña   | Rol           |
|-----------|--------------|---------------|
| `admin`   | `admin123`   | Administrador |
| `cliente` | `cliente123` | Cliente       |

> **Cambia estas contraseñas** (desde *Administración → Usuarios*) antes de usar la tienda con clientes reales.

Sin iniciar sesión se puede ver todo y añadir al carrito; para **comprar** hay que iniciar sesión o crear una cuenta de cliente.

## Estructura del proyecto (MVC)

```
aoiparadise/
├── app/
│   ├── Core/          Núcleo: Router, Controller base, Database, Auth, Config, Pdf...
│   ├── Models/        MODELOS: acceso a la base de datos (Producto, Pedido, Usuario, Carrito, Reserva, Reporte)
│   ├── Controllers/   CONTROLADORES: reciben la petición y deciden qué hacer
│   ├── Views/         VISTAS: HTML de cada página (layout/, catalogo/, pedidos/, pdf/...)
│   ├── Helpers/       Funciones de ayuda para las vistas y mensajes de aviso
│   ├── routes.php     Tabla de rutas  (ruta -> Controlador::método)
│   └── bootstrap.php  Arranque (autocarga de clases, sesión)
├── config/            config.example.php (la real, config.php, no se sube a Git)
├── database/          aoiparadise.sql: tablas + datos de ejemplo
├── public/            Única carpeta pública: index.php (controlador frontal), css/, bootstrap/ e imágenes
└── libs/ o vendor/    Dompdf (no se sube a Git)
```

**Cómo viaja una petición:** el navegador llama a `public/index.php?r=mangas` → el **Router** busca `mangas` en `app/routes.php` → ejecuta el método del **Controlador** → este pide los datos a los **Modelos** y dibuja una **Vista** dentro del diseño común (`Views/layout`).

Rutas principales (`index.php?r=...`): `inicio`, `mangas`, `figuras`, `productos`, `novedades`, `carrito`, `mis-pedidos`, `login`, `registro`, y para el administrador `usuarios`, `admin/productos`, `admin/stock`, `admin/pedidos`, `admin/compras`, `admin/reportes`.

## Subir a GitHub

```bash
git init
git add .
git commit -m "AoiParadise: tienda anime en PHP con MVC"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/aoiparadise.git
git push -u origin main
```

Si subes los archivos arrastrándolos en la web de GitHub, **no** incluyas `config/config.php` ni las carpetas `libs/` y `vendor/` (`.gitignore` solo funciona con Git).

## Contacto

aoiparadisetiendaanime@gmail.com
