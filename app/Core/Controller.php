<?php
namespace App\Core;

use App\Models\Carrito;
use App\Models\Pedido;
use App\Models\Producto;

// Base de todos los controladores: dibujar vistas, redirigir y proteger páginas.
abstract class Controller
{
    // Dibuja una vista dentro del diseño común (encabezado + menú + vista + pie de página).
    // $vista = 'catalogo/index'  ->  app/Views/catalogo/index.php
    // Variables especiales: $paginaActual (resalta el menú) y $cssExtra (hoja de estilos de la página)
    protected function render($vista, array $datos = [])
    {
        $datos['aviso'] = $this->aviso();
        $datos['menu'] = $this->datosMenu();
        if (!isset($datos['paginaActual'])) {
            $datos['paginaActual'] = '';
        }

        extract($datos, EXTR_SKIP);
        require APP_PATH . '/Views/layout/header.php';
        require APP_PATH . '/Views/layout/menu.php';
        require APP_PATH . '/Views/' . $vista . '.php';
        require APP_PATH . '/Views/layout/footer.php';
    }

    // Redirige a otra ruta de la aplicación y termina la petición
    protected function redirigir($ruta, array $params = [])
    {
        header('Location: ' . url($ruta, $params));
        exit;
    }

    // Redirige a una dirección ya armada con url() y le añade el mensaje (?msg=...)
    protected function redirigirUrl($direccion, $mensaje)
    {
        header('Location: ' . $direccion . (strpos($direccion, '?') !== false ? '&' : '?') . 'msg=' . $mensaje);
        exit;
    }

    // Redirige a una ruta mostrando un aviso (?msg=...)
    protected function redirigirConMensaje($ruta, $mensaje, array $params = [])
    {
        $this->redirigir($ruta, $params + ['msg' => $mensaje]);
    }

    protected function esPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    // Si la petición no es POST, vuelve a la ruta indicada
    protected function soloPost($rutaSiNo)
    {
        if (!$this->esPost()) {
            $this->redirigir($rutaSiNo);
        }
    }

    // Ponla al inicio de toda acción que SOLO el admin puede usar.
    // Ocultar el botón no basta: alguien podría escribir la URL a mano.
    protected function requerirAdmin()
    {
        if (!Auth::esAdmin()) {
            $this->redirigirConMensaje('inicio', 'sin_permiso');
        }
    }

    // Texto enviado por POST, sin espacios sobrantes ('' si no llegó)
    protected function post($campo)
    {
        return isset($_POST[$campo]) ? trim((string)$_POST[$campo]) : '';
    }

    // Texto recibido por la URL (GET), sin espacios sobrantes ('' si no llegó)
    protected function get($campo)
    {
        return isset($_GET[$campo]) ? trim((string)$_GET[$campo]) : '';
    }

    // Mensaje que llega por la URL (?msg=...) -> [color de Bootstrap, texto] o null
    private function aviso()
    {
        $mensajes = require APP_PATH . '/Helpers/mensajes.php';
        $clave = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
        return isset($mensajes[$clave]) ? $mensajes[$clave] : null;
    }

    // Datos del menú superior: unidades del carrito y globos de aviso del administrador
    private function datosMenu()
    {
        $menu = ['carrito' => Carrito::cantidad(), 'pendientes' => 0, 'stockBajo' => 0];

        if (Auth::esAdmin()) {
            // Pedidos que esperan aprobación (globo rojo)
            try {
                $menu['pendientes'] = Pedido::contarPendientes();
            } catch (\Throwable $e) {
                $menu['pendientes'] = 0;   // si la columna "estado" todavía no existe, simplemente no se muestra
            }

            // Productos agotados o con stock bajo (globo amarillo)
            try {
                $menu['stockBajo'] = Producto::contarStockBajo();
            } catch (\Throwable $e) {
                $menu['stockBajo'] = 0;    // si la columna "stock" todavía no existe, simplemente no se muestra
            }
        }
        return $menu;
    }
}
