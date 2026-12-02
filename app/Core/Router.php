<?php
namespace App\Core;

// Recibe la ruta de la URL (index.php?r=mangas/guardar) y llama al método del controlador que le toca.
class Router
{
    private $rutas;

    public function __construct(array $rutas)
    {
        $this->rutas = $rutas;
    }

    public function despachar()
    {
        $ruta = isset($_GET['r']) ? trim((string)$_GET['r'], '/') : '';
        if ($ruta === '') {
            $ruta = 'inicio';
        }

        if (!isset($this->rutas[$ruta])) {
            $clase = 'App\\Controllers\\ErrorController';
            (new $clase())->noEncontrado();
            return;
        }

        $definicion = $this->rutas[$ruta];
        $clase = 'App\\Controllers\\' . $definicion[0];
        $metodo = $definicion[1];
        $argumentos = isset($definicion[2]) ? $definicion[2] : [];

        $controlador = new $clase();
        $controlador->$metodo(...$argumentos);
    }
}
