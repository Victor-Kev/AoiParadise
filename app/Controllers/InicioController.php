<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Producto;

// Portada pública. Se abre sin iniciar sesión: portada, categorías, novedades reales de la tienda y ofertas
class InicioController extends Controller
{
    public function index()
    {
        // Ofertas REALES: productos con descuento vigente (se configuran desde el modo administrador)
        $ofertas = Producto::ofertas(8);
        foreach ($ofertas as $i => $o) {
            $ofertas[$i]['ruta'] = Producto::ruta($o['tipo']);
        }

        // Últimos 4 productos de cada tipo
        $definiciones = [
            ['tipo' => 'manga',    'titulo' => 'Mangas recién llegados', 'sub' => 'Los tomos más nuevos de la tienda', 'clase' => ''],
            ['tipo' => 'figura',   'titulo' => 'Figuras de colección',   'sub' => 'Piezas para lucir en tu vitrina',   'clase' => 'figura'],
            ['tipo' => 'producto', 'titulo' => 'Productos y accesorios', 'sub' => 'Llaveros, peluches y más',          'clase' => 'figura']
        ];
        $secciones = [];
        foreach ($definiciones as $d) {
            $d['ruta'] = Producto::ruta($d['tipo']);
            $d['items'] = Producto::ultimos($d['tipo'], 4);
            $secciones[] = $d;
        }

        $this->render('inicio/index', [
            'paginaActual' => 'inicio',
            'cssExtra'     => 'css/inicio.css',
            'ofertas'      => $ofertas,
            'secciones'    => $secciones
        ]);
    }
}
