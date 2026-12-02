<?php
// Arranque de la aplicación: rutas de carpetas, autocarga de clases, funciones de ayuda y sesión.

define('RAIZ', dirname(__DIR__));
define('APP_PATH', RAIZ . '/app');
define('PUBLIC_PATH', RAIZ . '/public');

// Autocarga: App\Models\Producto  ->  app/Models/Producto.php
spl_autoload_register(function ($clase) {
    $prefijo = 'App\\';
    if (strncmp($clase, $prefijo, strlen($prefijo)) !== 0) {
        return;
    }
    $archivo = APP_PATH . '/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

require APP_PATH . '/Helpers/funciones.php';
require APP_PATH . '/Helpers/vistas.php';

\App\Core\Auth::iniciarSesion();
