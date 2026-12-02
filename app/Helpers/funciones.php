<?php
// Funciones de ayuda disponibles en toda la aplicación (controladores y vistas).

require_once __DIR__ . '/iconos.php';

// Escapa texto para imprimirlo de forma segura dentro de HTML
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Dirección interna de la aplicación. Ejemplo: url('mangas', ['buscar' => 'one']) -> index.php?r=mangas&buscar=one
// Se usa para redirecciones (header Location). En el HTML usa enlace(), que además escapa los caracteres especiales.
function url($ruta = 'inicio', array $params = [])
{
    $direccion = 'index.php?r=' . $ruta;
    if ($params) {
        $direccion .= '&' . http_build_query($params);
    }
    return $direccion;
}

// Igual que url() pero lista para poner dentro de un atributo HTML (href, action)
function enlace($ruta = 'inicio', array $params = [])
{
    return e(url($ruta, $params));
}

// Los formularios GET pierden el "?r=..." de su action, por eso la ruta se envía como campo oculto
function campoRuta($ruta)
{
    return '<input type="hidden" name="r" value="' . e($ruta) . '">';
}

// Incluye un fragmento de vista (app/Views/partials/<nombre>.php) pasándole variables
function parcial($nombre, array $datos = [])
{
    extract($datos, EXTR_SKIP);
    require APP_PATH . '/Views/partials/' . $nombre . '.php';
}

// Fecha en formato AAAA-MM-DD y que exista de verdad (rechaza 2026-02-31)
function fechaValida($texto)
{
    $d = DateTime::createFromFormat('Y-m-d', (string)$texto);
    return $d && $d->format('Y-m-d') === $texto;
}

// Dibuja la barra de paginación manteniendo los filtros ($filtros = ['buscar' => '...', ...])
function paginacion($pagina, $totalPaginas, $ruta, array $filtros)
{
    if ($totalPaginas <= 1) {
        return;
    }
    $enlacePagina = function ($n) use ($ruta, $filtros) {
        $filtros['pagina'] = $n;
        return enlace($ruta, $filtros);
    };

    // Ventana de páginas: siempre la primera, la última y 2 a cada lado de la actual
    $numeros = [];
    for ($i = 1; $i <= $totalPaginas; $i++) {
        if ($i === 1 || $i === $totalPaginas || abs($i - $pagina) <= 2) {
            $numeros[] = $i;
        }
    }

    echo '<nav aria-label="Paginación"><ul class="pagination mb-0">';
    echo '<li class="page-item ' . ($pagina <= 1 ? 'disabled' : '') . '"><a class="page-link" href="' . $enlacePagina(max(1, $pagina - 1)) . '">&laquo; Anterior</a></li>';
    $anterior = 0;
    foreach ($numeros as $n) {
        if ($n - $anterior > 1) {
            echo '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
        }
        echo '<li class="page-item ' . ($n === $pagina ? 'active' : '') . '"><a class="page-link" href="' . $enlacePagina($n) . '">' . $n . '</a></li>';
        $anterior = $n;
    }
    echo '<li class="page-item ' . ($pagina >= $totalPaginas ? 'disabled' : '') . '"><a class="page-link" href="' . $enlacePagina(min($totalPaginas, $pagina + 1)) . '">Siguiente &raquo;</a></li>';
    echo '</ul></nav>';
}

// Atajos para las vistas: ¿hay sesión iniciada? ¿es administrador?
function estaLogueado()
{
    return \App\Core\Auth::logueado();
}

function esAdmin()
{
    return \App\Core\Auth::esAdmin();
}
