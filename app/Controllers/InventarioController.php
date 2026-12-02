<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Paginador;
use App\Models\Producto;

// Inventario del administrador: listado de todos los productos y panel de stock bajo
class InventarioController extends Controller
{
    // Tipo => [etiqueta, ruta de la página donde se gestiona]
    private function tipos()
    {
        $tipos = [];
        foreach (Producto::TIPOS as $clave => $t) {
            $tipos[$clave] = [$t['etiqueta'], $t['ruta']];
        }
        return $tipos;
    }

    // Listado de TODOS los productos de la tienda (mangas + figuras + productos)
    public function productos()
    {
        $this->requerirAdmin();

        $tipos = $this->tipos();
        $tipo = (isset($_GET['tipo']) && isset($tipos[$_GET['tipo']])) ? $_GET['tipo'] : '';
        $busqueda = $this->get('buscar');

        $error = false;
        $filas = [];
        $pag = new Paginador(0, 1, Producto::POR_PAGINA);

        try {
            $r = Producto::listadoAdmin($tipo, $busqueda, isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1);
            $filas = $r['filas'];
            $pag = $r['pag'];
        } catch (\Throwable $e) {
            $error = true;
        }

        $this->render('inventario/productos', [
            'paginaActual' => 'listado_productos',
            'hero'         => [
                'etiqueta' => 'Administración',
                'titulo'   => 'Productos',
                'texto'    => 'Mangas, figuras y productos en una sola lista. Filtra y entra a gestionarlos.'
            ],
            'tipos'        => $tipos,
            'tipo'         => $tipo,
            'busqueda'     => $busqueda,
            'filtros'      => ['tipo' => $tipo, 'buscar' => $busqueda],
            'error'        => $error,
            'filas'        => $filas,
            'pag'          => $pag
        ]);
    }

    // Panel de stock bajo: productos agotados o con pocas unidades
    public function stockBajo()
    {
        $this->requerirAdmin();

        $error = false;
        $filas = [];
        $agotados = 0;
        $bajos = 0;

        try {
            $filas = Producto::stockBajo();
            foreach ($filas as $f) {
                if ((int)$f['stock'] <= 0) {
                    $agotados++;
                } else {
                    $bajos++;
                }
            }
        } catch (\Throwable $e) {
            $error = true;
        }

        $this->render('inventario/stock_bajo', [
            'paginaActual' => 'stock_bajo',
            'hero'         => [
                'etiqueta' => 'Administración',
                'titulo'   => 'Stock bajo',
                'texto'    => 'Productos agotados o con ' . Producto::STOCK_BAJO . ' unidades o menos. Repón desde aquí.'
            ],
            'tipos'        => $this->tipos(),
            'error'        => $error,
            'filas'        => $filas,
            'agotados'     => $agotados,
            'bajos'        => $bajos
        ]);
    }

    // Repone stock (suma unidades) desde el panel de stock bajo
    public function reponer()
    {
        $this->requerirAdmin();
        $this->soloPost('admin/stock');

        $tipo = $this->post('tipo');
        $id = (int)$this->post('id');
        $cantidad = (int)$this->post('cantidad');

        if (!Producto::tipoValido($tipo) || $id < 1 || $cantidad < 1 || $cantidad > 999) {
            $this->redirigirConMensaje('admin/stock', 'stock_invalido');
        }

        try {
            Producto::reponerStock($tipo, $id, $cantidad);
        } catch (\Throwable $e) {
            $this->redirigirConMensaje('admin/stock', 'stock_invalido');
        }
        $this->redirigirConMensaje('admin/stock', 'stock_repuesto');
    }
}
