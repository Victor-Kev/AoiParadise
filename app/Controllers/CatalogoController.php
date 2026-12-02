<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Subida;
use App\Models\Producto;

// Catálogo de mangas, figuras y productos. Un solo controlador para los tres tipos:
// el router le indica cuál es ($tipo = 'manga' | 'figura' | 'producto').
class CatalogoController extends Controller
{
    // Textos propios de cada página del catálogo
    private const TEXTOS = [
        'manga' => [
            'singular'    => 'manga',
            'plural'      => 'mangas',
            'titulo'      => 'Mangas',
            'texto'       => 'Tu tienda de mangas, figuras y coleccionables anime',
            'portada'     => 'imagenes/Portmanga.jpg',
            'buscador'    => 'Buscar por título o género...',
            'etiqueta'    => 'Género',
            'maxDetalle'  => 150,
            'claseImagen' => '',
            'nuevo'       => 'Nuevo manga'
        ],
        'figura' => [
            'singular'    => 'figura',
            'plural'      => 'figuras',
            'titulo'      => 'Figuras',
            'texto'       => 'Figuras de colección de tus series favoritas',
            'portada'     => 'imagenes/Portfiguras.jpg',
            'buscador'    => 'Buscar por título o descripción...',
            'etiqueta'    => 'Descripción',
            'maxDetalle'  => 200,
            'claseImagen' => 'figura',
            'nuevo'       => 'Nueva figura'
        ],
        'producto' => [
            'singular'    => 'producto',
            'plural'      => 'productos',
            'titulo'      => 'Productos',
            'texto'       => 'Llaveros, peluches y accesorios para fans del anime',
            'portada'     => 'imagenes/Portproductos.jpg',
            'buscador'    => 'Buscar por título o descripción...',
            'etiqueta'    => 'Descripción',
            'maxDetalle'  => 200,
            'claseImagen' => 'figura',
            'nuevo'       => 'Nuevo producto'
        ]
    ];

    // ==================== S - SEARCH / R - READ (SCRUD) ====================
    public function listar($tipo)
    {
        $t = Producto::datosTipo($tipo);
        $busqueda = $this->get('buscar');
        $items = Producto::buscar($tipo, $busqueda);

        $this->render('catalogo/index', [
            'paginaActual' => $t['ruta'],
            'cssExtra'     => 'css/catalogo.css',
            'tipo'         => $tipo,
            'ruta'         => $t['ruta'],
            'campo'        => $t['campo'],
            'textos'       => self::TEXTOS[$tipo],
            'busqueda'     => $busqueda,
            'items'        => $items,
            'total'        => count($items)
        ]);
    }

    // ==================== C - CREATE / U - UPDATE (SCRUD) ====================
    public function guardar($tipo)
    {
        $this->requerirAdmin();
        $t = Producto::datosTipo($tipo);
        $ruta = $t['ruta'];

        // Si la imagen pesa más que el límite de PHP, $_POST llega vacío
        if (!$this->esPost() || empty($_POST)) {
            $this->redirigirConMensaje($ruta, 'imagen_invalida');
        }

        $id = (int)$this->post('id');
        $titulo = $this->post('titulo');
        $detalle = $this->post($t['campo']);   // el formulario usa el mismo nombre que la columna (genero / descripcion)
        $precio = (float)$this->post('precio');
        $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : -1;
        $descuento = (int)$this->post('descuento');
        $hasta = $this->post('descuento_hasta');

        if ($hasta === '' || $descuento === 0) {
            $hasta = null;   // sin fecha límite
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasta)
                  || !checkdate((int)substr($hasta, 5, 2), (int)substr($hasta, 8, 2), (int)substr($hasta, 0, 4))) {
            $hasta = false;  // fecha inválida
        }

        // Sube la imagen elegida en el computador a la carpeta del tipo (mangas/, figuras/ o productos/)
        $imagen = Subida::imagen('imagen_archivo', $t['carpeta'], $t['prefijo']);

        if ($imagen === false) {
            $this->redirigirConMensaje($ruta, 'imagen_invalida');
        }

        // Crear exige imagen; al editar es opcional (si no eligen otra, se conserva la actual)
        if ($titulo === '' || $detalle === '' || $precio <= 0 || $stock < 0 || $descuento < 0 || $descuento > 90
            || $hasta === false || ($id === 0 && $imagen === null)) {
            $this->redirigirConMensaje($ruta, 'invalido');
        }

        Producto::guardar($tipo, $id, [
            'titulo'    => $titulo,
            'detalle'   => $detalle,
            'precio'    => $precio,
            'stock'     => $stock,
            'descuento' => $descuento,
            'hasta'     => $hasta,
            'imagen'    => $imagen
        ]);

        $this->redirigirConMensaje($ruta, 'guardado');
    }

    // ==================== D - DELETE (SCRUD) ====================
    public function eliminar($tipo)
    {
        $this->requerirAdmin();
        $ruta = Producto::ruta($tipo);
        $this->soloPost($ruta);

        Producto::eliminar($tipo, (int)$this->post('id'));
        $this->redirigirConMensaje($ruta, 'eliminado');
    }
}
