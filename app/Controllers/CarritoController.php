<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Carrito;
use App\Models\Pedido;
use App\Models\Producto;

// Carrito de compras: lista lo que el cliente agregó, permite cambiar cantidades y finalizar la compra
class CarritoController extends Controller
{
    // Productos del carrito con su precio actual desde MySQL
    public function index()
    {
        // El administrador no compra
        if (Auth::esAdmin()) {
            $this->redirigirConMensaje('inicio', 'admin_no_compra');
        }

        list($items, $total) = Carrito::detalle();
        $unidades = array_sum(array_column($items, 'cantidad'));

        // STOCK: si algún producto ya no alcanza, no se puede finalizar la compra
        $hayProblemaStock = false;
        foreach ($items as $it) {
            if ($it['cantidad'] > $it['stock']) {
                $hayProblemaStock = true;
            }
        }

        $etiquetasTipo = [];
        foreach (Producto::TIPOS as $clave => $t) {
            $etiquetasTipo[$clave] = $t['etiqueta'];
        }

        $this->render('carrito/index', [
            'paginaActual'     => 'carrito',
            'hero'             => [
                'etiqueta' => 'Compras',
                'titulo'   => 'Tu carrito',
                'texto'    => $unidades > 0
                    ? $unidades . ($unidades === 1 ? ' producto en tu carrito' : ' productos en tu carrito')
                    : 'Todavía no agregaste productos'
            ],
            'items'            => $items,
            'total'            => $total,
            'unidades'         => $unidades,
            'etiquetasTipo'    => $etiquetasTipo,
            'hayProblemaStock' => $hayProblemaStock,
            'maxUnidades'      => Carrito::MAX_UNIDADES,
            'stockBajo'        => Producto::STOCK_BAJO
        ]);
    }

    // Añade UNA unidad de un producto (llega por POST desde las tarjetas del catálogo)
    public function agregar()
    {
        // El administrador no usa el carrito
        if (Auth::esAdmin()) {
            $this->redirigirConMensaje('inicio', 'admin_no_compra');
        }
        $this->soloPost('inicio');

        $tipo = $this->post('tipo');
        $id = (int)$this->post('id');

        if (!Producto::tipoValido($tipo) || $id <= 0) {
            $this->redirigir('inicio');
        }

        $mensaje = Carrito::agregar($tipo, $id);
        $this->redirigirConMensaje(Producto::ruta($tipo), $mensaje);
    }

    // Botones del carrito: más, menos, quitar, vaciar
    public function accion()
    {
        if (Auth::esAdmin() || !$this->esPost()) {
            $this->redirigir('inicio');
        }

        $mensaje = Carrito::cambiar($this->post('accion'), $this->post('clave'));

        if ($mensaje !== null) {
            $this->redirigirConMensaje('carrito', $mensaje);
        }
        $this->redirigir('carrito');
    }

    // Finalizar la compra: guarda el pedido y descuenta el stock
    public function comprar()
    {
        // Comprar exige cuenta de cliente (el carrito se conserva al iniciar sesión)
        if (!Auth::logueado()) {
            $this->redirigir('login', ['volver' => 'carrito', 'msg' => 'login_compra']);
        }
        if (Auth::esAdmin()) {
            $this->redirigirConMensaje('inicio', 'admin_no_compra');
        }
        $this->soloPost('carrito');

        $nombre = $this->post('nombre_titular');
        $direccion = $this->post('direccion');
        $ciudad = $this->post('ciudad');

        if ($nombre === '' || $direccion === '' || $ciudad === '') {
            $this->redirigirConMensaje('carrito', 'invalido');
        }

        // Los precios se leen de la base de datos (no del navegador)
        list($items, $total) = Carrito::detalle();

        if (empty($items)) {
            $this->redirigirConMensaje('carrito', 'carrito_vacio');
        }

        // STOCK: revisa antes de empezar que alcance para todo el carrito
        foreach ($items as $it) {
            if ($it['cantidad'] > $it['stock']) {
                $this->redirigirConMensaje('carrito', 'sin_stock');
            }
        }

        try {
            Pedido::registrarCompra($items, $nombre, $direccion, $ciudad, Auth::id());
        } catch (\Throwable $e) {
            $mensaje = ($e instanceof \RuntimeException && $e->getMessage() === 'sin_stock') ? 'sin_stock' : 'error_compra';
            $this->redirigirConMensaje('carrito', $mensaje);
        }

        Carrito::vaciar();
        $this->redirigirConMensaje('carrito', 'compra_ok');
    }
}
