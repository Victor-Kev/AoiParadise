<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Paginador;
use App\Models\Pedido;
use App\Models\Producto;

// Pedidos: compra directa de un producto, "Mis pedidos" del cliente y listados del administrador
class PedidoController extends Controller
{
    // ==================== C - CREATE: compra directa de UN producto (modal del catálogo) ====================
    public function comprarDirecto()
    {
        $this->soloPost('mangas');

        // Comprar exige cuenta de cliente (no basta con esconder el botón)
        if (!Auth::logueado()) {
            $this->redirigir('login', ['volver' => 'mangas', 'msg' => 'login_compra']);
        }

        // El administrador gestiona el catálogo y no compra (no basta con esconder el botón)
        if (Auth::esAdmin()) {
            $this->redirigirConMensaje('inicio', 'admin_no_compra');
        }

        $id = (int)$this->post('id');
        $nombre = $this->post('nombre_titular');
        $direccion = $this->post('direccion');
        $ciudad = $this->post('ciudad');

        // El pedido puede venir de la página de mangas, figuras o productos
        $tipo = $this->post('tipo');
        if (!Producto::tipoValido($tipo)) {
            $tipo = 'manga';
        }
        $volver = Producto::ruta($tipo);

        // El título y el precio se leen de la BASE DE DATOS, no del formulario:
        // así nadie puede alterar el precio desde el navegador.
        $producto = Producto::obtener($tipo, $id);

        if (!$producto || $nombre === '' || $direccion === '' || $ciudad === '') {
            $this->redirigirConMensaje($volver, 'invalido');
        }

        // STOCK: sin unidades no hay compra
        if ((int)$producto['stock'] < 1) {
            $this->redirigirConMensaje($volver, 'sin_stock');
        }

        $items = [[
            'tipo'     => $tipo,
            'id'       => $id,
            'titulo'   => $producto['titulo'],
            'precio'   => Producto::precioFinal($producto),   // con el descuento vigente, calculado en el servidor
            'cantidad' => 1
        ]];

        try {
            Pedido::registrarCompra($items, $nombre, $direccion, $ciudad, Auth::id());
        } catch (\Throwable $e) {
            // Normalmente: la base de datos no está importada o le falta una columna
            $mensaje = ($e instanceof \RuntimeException && $e->getMessage() === 'sin_stock') ? 'sin_stock' : 'error_compra';
            $this->redirigirConMensaje($volver, $mensaje);
        }

        $this->redirigirConMensaje($volver, 'compra_ok');
    }

    // ==================== Cliente: sus pedidos y el estado de cada uno ====================
    public function misPedidos()
    {
        if (!Auth::logueado()) {
            $this->redirigir('login', ['volver' => 'mis-pedidos']);
        }
        if (Auth::esAdmin()) {
            $this->redirigir('admin/pedidos');
        }

        $error = false;
        $pedidos = [];
        try {
            $pedidos = Pedido::deCliente(Auth::id());
        } catch (\Throwable $e) {
            $error = true;
        }

        $this->render('pedidos/mis_pedidos', [
            'paginaActual'   => 'mis_pedidos',
            'hero'           => [
                'etiqueta' => 'Mi cuenta',
                'titulo'   => 'Mis pedidos',
                'texto'    => 'Sigue el estado de tus compras y descarga tu comprobante cuando te las entreguen.'
            ],
            'error'          => $error,
            'pedidos'        => $pedidos,
            'mensajesEstado' => [
                'Pendiente' => 'Esperando la aprobación de la tienda.',
                'Aprobado'  => 'Tu pedido fue aprobado y está en camino.',
                'Rechazado' => 'La tienda no pudo aceptar este pedido.',
                'Entregado' => 'Pedido entregado. Ya puedes descargar tu comprobante.'
            ]
        ]);
    }

    // ==================== Administrador: listado de PEDIDOS (una fila por compra completa) ====================
    // Tiene nombres y direcciones de clientes, por eso nunca es público.
    public function listado()
    {
        $this->requerirAdmin();

        $busqueda = $this->get('buscar');
        // Estado elegido en las pestañas de arriba (vacío = todos)
        $estado = (isset($_GET['estado']) && in_array($_GET['estado'], Pedido::ESTADOS, true)) ? $_GET['estado'] : '';

        $error = false;
        $filas = [];
        $pag = new Paginador(0, 1, Pedido::POR_PAGINA);
        $conteos = array_fill_keys(Pedido::ESTADOS, 0);

        try {
            $r = Pedido::listado($busqueda, $estado, isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1);
            $filas = $r['filas'];
            $pag = $r['pag'];
            $conteos = Pedido::conteoPorEstado();
        } catch (\Throwable $e) {
            $error = true;
        }

        $this->render('pedidos/listado', [
            'paginaActual' => 'listado_pedidos',
            'hero'         => [
                'etiqueta' => 'Administración',
                'titulo'   => 'Pedidos',
                'texto'    => 'Cada fila es una compra completa, con todos sus productos.'
            ],
            'busqueda'     => $busqueda,
            'estado'       => $estado,
            'filtros'      => ['buscar' => $busqueda, 'estado' => $estado],
            'error'        => $error,
            'filas'        => $filas,
            'pag'          => $pag,
            'conteos'      => $conteos
        ]);
    }

    // Detalle de UN pedido (una compra completa)
    public function ver()
    {
        $this->requerirAdmin();

        $codigo = $this->get('codigo');
        if ($codigo === '') {
            $this->redirigirConMensaje('admin/pedidos', 'pedido_no_existe');
        }

        try {
            $lineas = Pedido::lineas($codigo);
        } catch (\Throwable $e) {
            $this->redirigirConMensaje('admin/pedidos', 'error_compra');
        }

        if (empty($lineas)) {
            $this->redirigirConMensaje('admin/pedidos', 'pedido_no_existe');
        }

        // Los datos del cliente son los mismos en todas las líneas de la compra
        $cabecera = $lineas[0];
        $unidades = 0;
        $total = 0;
        foreach ($lineas as $l) {
            $unidades += (int)$l['cantidad'];
            $total += $l['precio'] * $l['cantidad'];
        }

        $this->render('pedidos/ver', [
            'paginaActual' => 'ver_pedido',
            'hero'         => [
                'etiqueta' => 'Administración',
                'titulo'   => 'Pedido ' . $codigo,
                'texto'    => 'Detalle de la compra: cliente, envío y productos.'
            ],
            'codigo'       => $codigo,
            'lineas'       => $lineas,
            'cabecera'     => $cabecera,
            'estadoActual' => isset($cabecera['estado']) ? $cabecera['estado'] : 'Pendiente',
            'unidades'     => $unidades,
            'total'        => $total
        ]);
    }

    // ==================== U - UPDATE: aprobar, rechazar o entregar un pedido ====================
    public function cambiarEstado()
    {
        $this->requerirAdmin();

        $codigo = $this->post('codigo');
        $nuevo = isset($_POST['estado']) ? (string)$_POST['estado'] : '';
        $volver = isset($_POST['volver']) ? (string)$_POST['volver'] : '';

        // Solo se puede volver a las páginas de pedidos (lista blanca: nunca a una dirección escrita por el usuario)
        if (!preg_match('#^index\.php\?r=admin/pedidos(/ver)?(&[A-Za-z0-9_=&%.+\-]*)?$#', $volver)) {
            $volver = url('admin/pedidos');
        }

        if (!$this->esPost() || $codigo === '' || !in_array($nuevo, Pedido::ESTADOS, true)) {
            $this->redirigirUrl($volver, 'estado_invalido');
        }

        $mensaje = Pedido::cambiarEstado($codigo, $nuevo);

        if ($mensaje === 'pedido_no_existe') {
            $this->redirigirConMensaje('admin/pedidos', 'pedido_no_existe');
        }
        $this->redirigirUrl($volver, $mensaje);
    }

    // ==================== Administrador: listado de COMPRAS (una fila por producto comprado) ====================
    public function compras()
    {
        $this->requerirAdmin();

        $busqueda = $this->get('buscar');
        $desde = (isset($_GET['desde']) && fechaValida($_GET['desde'])) ? $_GET['desde'] : '';
        $hasta = (isset($_GET['hasta']) && fechaValida($_GET['hasta'])) ? $_GET['hasta'] : '';
        $estado = (isset($_GET['estado']) && in_array($_GET['estado'], Pedido::ESTADOS, true)) ? $_GET['estado'] : '';
        $rangoInvertido = ($desde !== '' && $hasta !== '' && $desde > $hasta);

        $filtros = ['buscar' => $busqueda, 'desde' => $desde, 'hasta' => $hasta, 'estado' => $estado];

        $error = false;
        $filas = [];
        $pag = new Paginador(0, 1, Pedido::POR_PAGINA);
        $unidadesTotal = 0;
        $dineroTotal = 0;

        try {
            $r = Pedido::compras($filtros, isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1);
            $filas = $r['filas'];
            $pag = $r['pag'];
            $unidadesTotal = $r['unidades'];
            $dineroTotal = $r['dinero'];
        } catch (\Throwable $e) {
            $error = true;
        }

        $this->render('pedidos/compras', [
            'paginaActual'   => 'listado_compras',
            'hero'           => [
                'etiqueta' => 'Administración',
                'titulo'   => 'Compras',
                'texto'    => 'Cada fila es un producto comprado. Filtra por fechas y revisa los totales.'
            ],
            'busqueda'       => $busqueda,
            'desde'          => $desde,
            'hasta'          => $hasta,
            'estado'         => $estado,
            'filtros'        => $filtros,
            'rangoInvertido' => $rangoInvertido,
            'error'          => $error,
            'filas'          => $filas,
            'pag'            => $pag,
            'unidadesTotal'  => $unidadesTotal,
            'dineroTotal'    => $dineroTotal
        ]);
    }
}
