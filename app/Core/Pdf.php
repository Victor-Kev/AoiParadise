<?php
namespace App\Core;

// Genera PDF con Dompdf (HTML + CSS -> PDF). Dompdf se puede instalar de dos formas; se aceptan las dos:
//   a) con Composer         -> carpeta vendor/            (composer install)
//   b) descarga manual      -> carpeta libs/dompdf/       (libs/dompdf/autoload.inc.php)
class Pdf
{
    // Ruta del cargador de Dompdf, o null si no está instalado
    public static function rutaCargador()
    {
        $rutas = [
            RAIZ . '/vendor/autoload.php',
            RAIZ . '/libs/dompdf/autoload.inc.php'
        ];
        foreach ($rutas as $ruta) {
            if (is_file($ruta)) {
                return $ruta;
            }
        }
        return null;
    }

    public static function instalado()
    {
        return self::rutaCargador() !== null;
    }

    // Carga Dompdf. Devuelve true si quedó disponible.
    public static function cargar()
    {
        $ruta = self::rutaCargador();
        if ($ruta === null) {
            return false;
        }
        require_once $ruta;
        return class_exists('Dompdf\Dompdf');
    }

    // Envuelve el cuerpo HTML de un reporte en la página común (encabezado, pie y estilos de la tienda)
    public static function plantilla($titulo, $subtitulo, $cuerpo)
    {
        $estilos = file_get_contents(APP_PATH . '/Views/pdf/estilos.css');
        ob_start();
        require APP_PATH . '/Views/pdf/base.php';
        return ob_get_clean();
    }

    // Convierte el HTML en PDF y lo envía: se ve en el navegador, o se descarga con ?descargar=1
    public static function enviar($titulo, $subtitulo, $cuerpo, $nombreArchivo)
    {
        $html = self::plantilla($titulo, $subtitulo, $cuerpo);

        $opciones = new \Dompdf\Options();
        $opciones->set('isRemoteEnabled', false);
        $opciones->set('defaultFont', 'DejaVu Sans');   // incluida en Dompdf: soporta tildes y la ñ

        $dompdf = new \Dompdf\Dompdf($opciones);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Numeración "Página X de Y" en todas las páginas
        $canvas = $dompdf->getCanvas();
        $metricas = $dompdf->getFontMetrics();
        $fuente = $metricas->getFont('DejaVu Sans');
        $texto = 'Página {PAGE_NUM} de {PAGE_COUNT}';
        if (!$fuente) {
            $fuente = $metricas->getFont('helvetica');
            $texto = 'Pagina {PAGE_NUM} de {PAGE_COUNT}';
        }
        $canvas->page_text(470, 812, $texto, $fuente, 8, [0.48, 0.42, 0.35]);

        $descargar = (isset($_GET['descargar']) && $_GET['descargar'] === '1');

        // Antes del PDF no debe haberse impreso NADA (ni un espacio), o el archivo sale dañado
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        $dompdf->stream($nombreArchivo, ['Attachment' => $descargar]);
        exit;
    }
}
