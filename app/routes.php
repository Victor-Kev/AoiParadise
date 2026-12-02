<?php
// Tabla de rutas:  'ruta de la URL' => [Controlador, método, [argumentos opcionales]]
// Se usa así:  index.php?r=mangas   ·   index.php?r=admin/pedidos&estado=Pendiente
$rutas = [
    // ---- Público ----
    'inicio'            => ['InicioController', 'index'],
    'novedades'         => ['NovedadesController', 'index'],
    'novedades/reservar' => ['NovedadesController', 'reservar'],

    // ---- Cuenta ----
    'login'             => ['AuthController', 'formularioLogin'],
    'login/procesar'    => ['AuthController', 'procesarLogin'],
    'logout'            => ['AuthController', 'logout'],
    'registro'          => ['AuthController', 'formularioRegistro'],
    'registro/guardar'  => ['AuthController', 'registrar'],

    // ---- Compras del cliente ----
    'carrito'           => ['CarritoController', 'index'],
    'carrito/agregar'   => ['CarritoController', 'agregar'],
    'carrito/accion'    => ['CarritoController', 'accion'],
    'carrito/comprar'   => ['CarritoController', 'comprar'],
    'pedido/comprar'    => ['PedidoController', 'comprarDirecto'],
    'mis-pedidos'       => ['PedidoController', 'misPedidos'],
    'comprobante'       => ['ReporteController', 'comprobante'],

    // ---- Administración ----
    'usuarios'          => ['UsuarioController', 'index'],
    'usuarios/guardar'  => ['UsuarioController', 'guardar'],
    'usuarios/eliminar' => ['UsuarioController', 'eliminar'],
    'novedades/eliminar-reserva' => ['NovedadesController', 'eliminarReserva'],

    'admin/productos'   => ['InventarioController', 'productos'],
    'admin/stock'       => ['InventarioController', 'stockBajo'],
    'admin/stock/reponer' => ['InventarioController', 'reponer'],

    'admin/pedidos'        => ['PedidoController', 'listado'],
    'admin/pedidos/ver'    => ['PedidoController', 'ver'],
    'admin/pedidos/estado' => ['PedidoController', 'cambiarEstado'],
    'admin/compras'        => ['PedidoController', 'compras'],

    'admin/reportes'              => ['ReporteController', 'index'],
    'admin/reportes/ventas'       => ['ReporteController', 'ventas'],
    'admin/reportes/mas-vendidos' => ['ReporteController', 'masVendidos'],
    'admin/reportes/catalogo'     => ['ReporteController', 'catalogo'],
    'admin/reportes/pedido'       => ['ReporteController', 'pedido'],
];

// Catálogo: mangas, figuras y productos comparten controlador (el último dato indica el tipo)
foreach (['manga' => 'mangas', 'figura' => 'figuras', 'producto' => 'productos'] as $tipo => $ruta) {
    $rutas[$ruta]               = ['CatalogoController', 'listar', [$tipo]];
    $rutas[$ruta . '/guardar']  = ['CatalogoController', 'guardar', [$tipo]];
    $rutas[$ruta . '/eliminar'] = ['CatalogoController', 'eliminar', [$tipo]];
}

return $rutas;
