<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Paginador;

// Mangas, figuras y productos comparten la misma estructura: un solo modelo para los tres.
// Cada tipo apunta a su tabla; el nombre de la tabla SIEMPRE sale de esta lista fija
// (nunca de texto escrito por el usuario), así que es seguro usarlo dentro del SQL.
class Producto
{
    // Con esta cantidad o menos, el producto se considera "con stock bajo" (aviso del administrador)
    const STOCK_BAJO = 3;
    const POR_PAGINA = 10;

    const TIPOS = [
        'manga' => [
            'tabla' => 'mangas', 'campo' => 'genero', 'etiqueta' => 'Manga',
            'ruta' => 'mangas', 'carpeta' => 'mangas', 'prefijo' => 'manga'
        ],
        'figura' => [
            'tabla' => 'figuras', 'campo' => 'descripcion', 'etiqueta' => 'Figura',
            'ruta' => 'figuras', 'carpeta' => 'figuras', 'prefijo' => 'figura'
        ],
        'producto' => [
            'tabla' => 'productos', 'campo' => 'descripcion', 'etiqueta' => 'Producto',
            'ruta' => 'productos', 'carpeta' => 'productos', 'prefijo' => 'producto'
        ]
    ];

    // ===== Tipos =====

    public static function tipoValido($tipo)
    {
        return isset(self::TIPOS[$tipo]);
    }

    // Datos del tipo (tabla, campo de detalle, ruta...) o null si no existe
    public static function datosTipo($tipo)
    {
        return isset(self::TIPOS[$tipo]) ? self::TIPOS[$tipo] : null;
    }

    // Ruta de la página donde se muestra ese tipo de producto
    public static function ruta($tipo)
    {
        return isset(self::TIPOS[$tipo]) ? self::TIPOS[$tipo]['ruta'] : 'mangas';
    }

    // SELECT que junta las tres tablas en una sola lista.
    // {detalle} se reemplaza por la columna propia de cada tabla (genero o descripcion).
    private static function union($columnas, $etiquetaComoTipo = false)
    {
        $partes = [];
        foreach (self::TIPOS as $tipo => $t) {
            $valorTipo = $etiquetaComoTipo ? $t['etiqueta'] : $tipo;
            $cols = str_replace('{detalle}', $t['campo'], $columnas);
            $partes[] = "SELECT '" . $valorTipo . "' AS tipo, " . $cols . " FROM " . $t['tabla'];
        }
        return implode(' UNION ALL ', $partes);
    }

    // ===== SCRUD =====

    // S - SEARCH / R - READ: productos de un tipo, con búsqueda opcional por título o detalle
    public static function buscar($tipo, $texto = '')
    {
        $t = self::datosTipo($tipo);
        if ($t === null) {
            return [];
        }
        if ($texto !== '') {
            $like = '%' . $texto . '%';
            return Database::consultar(
                "SELECT * FROM {$t['tabla']} WHERE titulo LIKE ? OR {$t['campo']} LIKE ? ORDER BY id",
                'ss',
                [$like, $like]
            )->fetch_all(MYSQLI_ASSOC);
        }
        return Database::consultar("SELECT * FROM {$t['tabla']} ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }

    // Un producto por su id (o null si no existe)
    public static function obtener($tipo, $id)
    {
        $t = self::datosTipo($tipo);
        if ($t === null) {
            return null;
        }
        $fila = Database::consultar("SELECT * FROM {$t['tabla']} WHERE id = ?", 'i', [(int)$id])->fetch_assoc();
        return $fila ? $fila : null;
    }

    // C - CREATE / U - UPDATE. $id = 0 crea uno nuevo; $id > 0 edita.
    // $d = [titulo, detalle, precio, stock, descuento, hasta (fecha o null), imagen (ruta o null para conservar la actual)]
    public static function guardar($tipo, $id, array $d)
    {
        $t = self::datosTipo($tipo);
        if ($t === null) {
            return;
        }

        if ($id > 0) {
            if ($d['imagen'] !== null) {
                Database::ejecutar(
                    "UPDATE {$t['tabla']} SET titulo = ?, {$t['campo']} = ?, precio = ?, imagen = ?, stock = ?, descuento = ?, descuento_hasta = ? WHERE id = ?",
                    'ssdsiisi',
                    [$d['titulo'], $d['detalle'], $d['precio'], $d['imagen'], $d['stock'], $d['descuento'], $d['hasta'], $id]
                );
            } else {
                Database::ejecutar(
                    "UPDATE {$t['tabla']} SET titulo = ?, {$t['campo']} = ?, precio = ?, stock = ?, descuento = ?, descuento_hasta = ? WHERE id = ?",
                    'ssdiisi',
                    [$d['titulo'], $d['detalle'], $d['precio'], $d['stock'], $d['descuento'], $d['hasta'], $id]
                );
            }
        } else {
            Database::ejecutar(
                "INSERT INTO {$t['tabla']} (titulo, {$t['campo']}, precio, imagen, stock, descuento, descuento_hasta) VALUES (?, ?, ?, ?, ?, ?, ?)",
                'ssdsiis',
                [$d['titulo'], $d['detalle'], $d['precio'], $d['imagen'], $d['stock'], $d['descuento'], $d['hasta']]
            );
        }
    }

    // D - DELETE
    public static function eliminar($tipo, $id)
    {
        $t = self::datosTipo($tipo);
        if ($t === null) {
            return;
        }
        Database::ejecutar("DELETE FROM {$t['tabla']} WHERE id = ?", 'i', [(int)$id]);
    }

    // ===== Descuentos =====

    // Porcentaje de descuento que está vigente HOY en un producto (0 si no tiene o ya venció)
    public static function descuentoVigente($fila)
    {
        $d = isset($fila['descuento']) ? (int)$fila['descuento'] : 0;
        if ($d <= 0) {
            return 0;
        }
        if (!empty($fila['descuento_hasta']) && $fila['descuento_hasta'] < date('Y-m-d')) {
            return 0;
        }
        return min($d, 90);
    }

    // Precio que paga el cliente (con el descuento vigente). Siempre se calcula en el servidor.
    public static function precioFinal($fila)
    {
        return round($fila['precio'] * (100 - self::descuentoVigente($fila)) / 100, 2);
    }

    // ===== Stock =====

    // Stock actual de un producto (0 si no existe)
    public static function stockDe($tipo, $id)
    {
        $producto = self::obtener($tipo, $id);
        return $producto ? (int)$producto['stock'] : 0;
    }

    // Descuenta stock de forma atómica: solo si hay suficiente. Devuelve true si se pudo.
    public static function descontarStock($tipo, $id, $cantidad)
    {
        $t = self::datosTipo($tipo);
        if ($t === null) {
            return false;
        }
        $stmt = Database::ejecutar(
            "UPDATE {$t['tabla']} SET stock = stock - ? WHERE id = ? AND stock >= ?",
            'iii',
            [(int)$cantidad, (int)$id, (int)$cantidad]
        );
        return $stmt->affected_rows === 1;
    }

    // Devuelve unidades al stock (pedido rechazado)
    public static function devolverStock($tipo, $id, $cantidad)
    {
        self::reponerStock($tipo, $id, $cantidad);
    }

    // Suma unidades al stock (reposición del administrador)
    public static function reponerStock($tipo, $id, $cantidad)
    {
        $t = self::datosTipo($tipo);
        if ($t === null) {
            return;
        }
        Database::ejecutar("UPDATE {$t['tabla']} SET stock = stock + ? WHERE id = ?", 'ii', [(int)$cantidad, (int)$id]);
    }

    // Cuántos productos (mangas + figuras + productos) están agotados o con stock bajo
    public static function contarStockBajo()
    {
        $n = 0;
        foreach (self::TIPOS as $t) {
            $r = Database::consultar("SELECT COUNT(*) AS n FROM {$t['tabla']} WHERE stock <= " . self::STOCK_BAJO);
            $n += (int)$r->fetch_assoc()['n'];
        }
        return $n;
    }

    // Productos agotados o con pocas unidades (las tres tablas en una sola lista)
    public static function stockBajo()
    {
        $sql = "SELECT * FROM (" . self::union('id, titulo, {detalle} AS detalle, imagen, stock') . ") AS t
                WHERE stock <= " . self::STOCK_BAJO . "
                ORDER BY stock ASC, titulo";
        return Database::consultar($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // ===== Portada =====

    // Ofertas REALES: productos con descuento vigente (se configuran desde el modo administrador)
    public static function ofertas($limite = 8)
    {
        try {
            $sql = "SELECT * FROM (" . self::union('id, titulo, precio, imagen, stock, descuento, descuento_hasta') . ") AS t
                    WHERE descuento > 0 AND stock > 0 AND (descuento_hasta IS NULL OR descuento_hasta >= CURDATE())
                    ORDER BY descuento DESC, id DESC LIMIT " . (int)$limite;
            return Database::consultar($sql)->fetch_all(MYSQLI_ASSOC);
        } catch (\Throwable $e) {
            return [];   // si falta la columna "descuento", la sección simplemente no se muestra
        }
    }

    // Últimos productos agregados de un tipo
    public static function ultimos($tipo, $cantidad = 4)
    {
        $t = self::datosTipo($tipo);
        if ($t === null) {
            return [];
        }
        try {
            $sql = "SELECT id, titulo, precio, imagen, stock, descuento, descuento_hasta, {$t['campo']} AS detalle
                    FROM {$t['tabla']} ORDER BY id DESC LIMIT " . (int)$cantidad;
            return Database::consultar($sql)->fetch_all(MYSQLI_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    // ===== Listados de administración =====

    // Listado paginado de TODOS los productos, con filtro por tipo y búsqueda
    public static function listadoAdmin($tipo, $busqueda, $paginaSolicitada)
    {
        $donde = '';
        $tiposBind = '';
        $params = [];
        if ($tipo !== '') {
            $donde .= ' AND tipo = ?';
            $tiposBind .= 's';
            $params[] = $tipo;
        }
        if ($busqueda !== '') {
            $donde .= ' AND (titulo LIKE ? OR detalle LIKE ?)';
            $tiposBind .= 'ss';
            $like = '%' . $busqueda . '%';
            $params[] = $like;
            $params[] = $like;
        }

        $union = '(' . self::union('id, titulo, {detalle} AS detalle, precio, imagen, stock') . ') AS t';

        $fila = Database::consultar("SELECT COUNT(*) AS n FROM $union WHERE 1=1 $donde", $tiposBind, $params)->fetch_assoc();
        $pag = new Paginador((int)$fila['n'], $paginaSolicitada, self::POR_PAGINA);

        $filas = Database::consultar(
            "SELECT tipo, id, titulo, detalle, precio, imagen, stock FROM $union WHERE 1=1 $donde
             ORDER BY FIELD(tipo, 'manga', 'figura', 'producto'), id LIMIT " . $pag->porPagina . " OFFSET " . $pag->desde,
            $tiposBind,
            $params
        )->fetch_all(MYSQLI_ASSOC);

        return ['filas' => $filas, 'pag' => $pag];
    }

    // Lista de precios para el catálogo en PDF. $etiqueta = 'Manga' | 'Figura' | 'Producto' | '' (todos)
    public static function catalogo($etiqueta = '')
    {
        $base = self::union('id, titulo, {detalle} AS detalle, precio', true);
        if ($etiqueta !== '') {
            return Database::consultar("SELECT * FROM ($base) t WHERE tipo = ? ORDER BY tipo, titulo", 's', [$etiqueta])->fetch_all(MYSQLI_ASSOC);
        }
        return Database::consultar("SELECT * FROM ($base) t ORDER BY tipo, titulo")->fetch_all(MYSQLI_ASSOC);
    }
}
