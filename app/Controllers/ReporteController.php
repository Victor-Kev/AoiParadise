<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Pdf;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Reporte;

// Reportes y comprobantes en PDF
class ReporteController extends Controller
{
    // Centro de reportes - SOLO administrador
    public function index()
    {
        $this->requerirAdmin();

        $this->render('reportes/index', [
            'paginaActual'    => 'listados',
            'hero'            => [
                'etiqueta' => 'Administración',
                'titulo'   => 'Reportes en PDF',
                'texto'    => 'Genera reportes de ventas por fechas, productos más vendidos y el catálogo.'
            ],
            'dompdfInstalado' => Pdf::instalado()
        ]);
    }

    // Reporte de ventas: resumen, ventas por día y detalle. ?desde=&hasta=&buscar=&estado=&descargar=1
    public function ventas()
    {
        $this->requerirAdmin();

        list($desde, $hasta) = $this->fechasGet();
        $buscar = $this->get('buscar');
        $estado = $this->estadoGet();

        $datos = Reporte::ventas($desde, $hasta, $estado, $buscar);
        $subtitulo = $this->describirPeriodo($desde, $hasta) . '   |   ' . $this->describirEstado($estado)
                   . ($buscar !== '' ? '   |   Filtro: "' . $buscar . '"' : '');

        $this->entregarPdf('Reporte de ventas', $subtitulo, 'ventas', $datos, 'reporte_ventas.pdf');
    }

    // Ranking de productos más vendidos, con barras. ?desde=&hasta=&estado=&descargar=1
    public function masVendidos()
    {
        $this->requerirAdmin();

        list($desde, $hasta) = $this->fechasGet();
        $estado = $this->estadoGet();

        $ranking = Reporte::masVendidos($desde, $hasta, $estado);
        $subtitulo = $this->describirPeriodo($desde, $hasta) . '   |   ' . $this->describirEstado($estado) . '   |   Top 20';

        $this->entregarPdf('Productos más vendidos', $subtitulo, 'mas_vendidos', ['ranking' => $ranking], 'productos_mas_vendidos.pdf');
    }

    // Catálogo de productos. ?tipo=Manga|Figura|Producto&descargar=1
    public function catalogo()
    {
        $this->requerirAdmin();

        $tipo = $this->get('tipo');
        $etiquetas = [];
        foreach (Producto::TIPOS as $t) {
            $etiquetas[] = $t['etiqueta'];
        }
        if (!in_array($tipo, $etiquetas, true)) {
            $tipo = '';
        }

        $productos = Producto::catalogo($tipo);
        $subtitulo = ($tipo !== '' ? 'Tipo: ' . $tipo : 'Todos los tipos') . '   |   ' . count($productos) . ' productos';

        $this->entregarPdf('Catálogo de productos', $subtitulo, 'catalogo', ['productos' => $productos], 'catalogo_productos.pdf');
    }

    // Comprobante de un pedido (administrador). ?cod=CODIGO&descargar=1
    public function pedido()
    {
        $this->requerirAdmin();

        $cod = $this->get('cod');
        $filas = Pedido::lineas($cod);

        if (empty($filas)) {
            $this->redirigir('admin/pedidos');
        }

        $this->comprobante($cod, $filas, false);
    }

    // Comprobante para el CLIENTE: solo de SUS pedidos y solo si ya fueron entregados. ?cod=CODIGO&descargar=1
    public function comprobante($cod = null, $filas = null, $esCliente = true)
    {
        if ($filas === null) {
            if (!Auth::logueado() || Auth::esAdmin()) {
                $this->redirigir('login', ['volver' => 'mis-pedidos']);
            }

            $cod = $this->get('cod');
            $filas = Pedido::lineasEntregadasDeCliente($cod, Auth::id());

            if (empty($filas)) {
                $this->redirigirConMensaje('mis-pedidos', 'sin_comprobante');
            }
        }

        $cab = $filas[0];
        $total = 0;
        $unidades = 0;
        foreach ($filas as $f) {
            $total += $f['cantidad'] * $f['precio'];
            $unidades += $f['cantidad'];
        }

        $subtitulo = 'Pedido ' . $cod . '   |   ' . date('d/m/Y H:i', strtotime($cab['fecha']));
        $archivo = ($esCliente ? 'comprobante_' : 'pedido_') . preg_replace('/[^A-Za-z0-9_-]/', '', $cod) . '.pdf';

        $this->entregarPdf('Comprobante de pedido', $subtitulo, 'pedido', [
            'filas'     => $filas,
            'cab'       => $cab,
            'total'     => $total,
            'unidades'  => $unidades,
            'esCliente' => $esCliente
        ], $archivo);
    }

    // ---------- Ayudas ----------

    // Arma el cuerpo del PDF con la vista app/Views/pdf/<vista>.php y lo envía al navegador
    private function entregarPdf($titulo, $subtitulo, $vista, array $datos, $archivo)
    {
        if (!Pdf::cargar()) {
            require APP_PATH . '/Views/pdf/falta_dompdf.php';
            exit;
        }

        extract($datos, EXTR_SKIP);
        ob_start();
        require APP_PATH . '/Views/pdf/' . $vista . '.php';
        $cuerpo = ob_get_clean();

        Pdf::enviar($titulo, $subtitulo, $cuerpo, $archivo);
    }

    // Lee ?desde= y ?hasta= (formato AAAA-MM-DD). Si vienen al revés, los intercambia.
    private function fechasGet()
    {
        $desde = $this->get('desde');
        $hasta = $this->get('hasta');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde)) {
            $desde = '';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasta)) {
            $hasta = '';
        }
        if ($desde !== '' && $hasta !== '' && $desde > $hasta) {
            $tmp = $desde;
            $desde = $hasta;
            $hasta = $tmp;
        }
        return [$desde, $hasta];
    }

    // Qué pedidos entran en el reporte (?estado=). Por defecto: solo los confirmados (aprobados y entregados)
    private function estadoGet()
    {
        return isset($_GET['estado']) ? (string)$_GET['estado'] : 'confirmados';
    }

    private function describirEstado($estado)
    {
        if ($estado === 'todos') {
            return 'Todos los pedidos';
        }
        if (in_array($estado, Pedido::ESTADOS, true)) {
            return 'Pedidos ' . strtolower($estado) . 's';
        }
        return 'Solo pedidos aprobados y entregados';
    }

    private function describirPeriodo($desde, $hasta)
    {
        if ($desde !== '' && $hasta !== '') {
            return 'Periodo: del ' . date('d/m/Y', strtotime($desde)) . ' al ' . date('d/m/Y', strtotime($hasta));
        }
        if ($desde !== '') {
            return 'Periodo: desde el ' . date('d/m/Y', strtotime($desde));
        }
        if ($hasta !== '') {
            return 'Periodo: hasta el ' . date('d/m/Y', strtotime($hasta));
        }
        return 'Periodo: todo el historial';
    }
}
