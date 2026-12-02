<?php
// Controlador frontal: TODAS las peticiones entran por aquí (index.php?r=ruta).
require __DIR__ . '/../app/bootstrap.php';

$rutas = require APP_PATH . '/routes.php';
(new App\Core\Router($rutas))->despachar();
