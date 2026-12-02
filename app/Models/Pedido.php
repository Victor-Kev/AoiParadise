<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Paginador;

// Cada compra completa (una o varias líneas de producto) comparte un código único.
// Formato: P + año(2) mes día + hora minuto + 4 caracteres al azar. Ejemplo: P2610272030A1B2
class Pedido
{
    const ESTADOS = ['Pendiente', 'Aprobado', 'Rechazado', 'Entregado'];
    const POR_PAGINA = 10;

    // ===== Estados =====

    // Qué cambios de estado se permiten desde cada estado.
    // Se valida también en el servidor (cambiarEstado), no solo en los botones.
    public static function transiciones($estado)
    {
        $mapa = [
            'Pendiente' => ['Aprobado', 'Rechazado'],
            'Aprobado'  => ['Entregado', 'Rechazado'],
            'Rechazado' => ['Pendiente'],
            'Entregado' => []
        ];
        return isset($mapa[$estado]) ? $mapa[$estado] : [];
    }

    // Cambia el estado de TODAS las líneas de un pedido. Devuelve la clave del mensaje a mostrar.
    public static function cambiarEstado($codigo, $nuevo)
    {
        $db = Database::conexion();

        try {
            // Estado actual del pedido (todas sus líneas comparten el mismo estado)
            $fila = Database::consultar("SELECT estado FROM pedidos WHERE codigo = ? LIMIT 1", 's', [$codigo])->fetch_assoc();
            if (!$fila) {
                return 'pedido_no_existe';
            }

            // Solo se permiten los cambios válidos (ej: no se puede entregar un pedido pendiente)
            if (!in_array($nuevo, self::transiciones($fila['estado']), true)) {
                return 'estado_invalido';
            }

            // ==================== U - UPDATE (SCRUD) ====================
            $db->begin_transaction();

            // STOCK: al rechazar se devuelven las unidades; al reactivar un pedido rechazado se vuelven a descontar
            // (los pedidos antiguos sin producto_id no mueven stock)
            if ($nuevo === 'Rechazado' || ($fila['estado'] === 'Rechazado' && $nuevo === 'Pendiente')) {
                $lineas = Database::consultar(
                    "SELECT tipo, producto_id, SUM(cantidad) AS unidades FROM pedidos WHERE codigo = ? AND producto_id IS NOT NULL GROUP BY tipo, producto_id",
                    's',
                    [$codigo]
                )->fetch_all(MYSQLI_ASSOC);

                foreach ($lineas as $l) {
                    if ($nuevo === 'Rechazado') {
                        Producto::devolverStock($l['tipo'], (int)$l['producto_id'], (int)$l['unidades']);
                    } elseif (!Producto::descontarStock($l['tipo'], (int)$l['producto_id'], (int)$l['unidades'])) {
                        $db->rollback();
                        return 'sin_stock_pedido';
                    }
                }
            }

            Database::ejecutar("UPDATE pedidos SET estado = ?, fecha_estado = NOW() WHERE codigo = ?", 'ss', [$nuevo, $codigo]);
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollback();
            return 'estado_invalido';   // normalmente: la base de datos no está importada o le falta la columna "estado"
        }

        return 'estado_' . strtolower($nuevo);
    }

    // ===== Compras =====

    public static function generarCodigo()
    {
        return 'P' . date('ymdHi') . strtoupper(bin2hex(random_bytes(2)));
    }

    // ==================== C - CREATE (SCRUD) ====================
    // Guarda una compra: un registro en "pedidos" por cada producto (todos con el mismo código), todo dentro
    // de una transacción: o se guardan TODOS o no se guarda NINGUNO. Descuenta el stock de cada producto.
    // Nunca se guarda número de tarjeta ni CVV.
    // $items = [['tipo', 'id', 'titulo', 'precio', 'cantidad'], ...]. Devuelve el código del pedido.
    // Lanza RuntimeException('sin_stock') si otra compra se llevó las unidades.
    public static function registrarCompra(array $items, $nombre, $direccion, $ciudad, $usuarioId)
    {
        $db = Database::conexion();
        $codigo = self::generarCodigo();

        try {
            $db->begin_transaction();

            $stmt = $db->prepare("INSERT INTO pedidos (codigo, producto, precio, cantidad, nombre_titular, direccion, ciudad, tipo, producto_id, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdissssii", $codigo, $producto, $precio, $cantidad, $nombre, $direccion, $ciudad, $tipoItem, $idItem, $usuarioId);

            foreach ($items as $it) {
                $producto = $it['titulo'];
                $precio = $it['precio'];
                $cantidad = $it['cantidad'];
                $tipoItem = $it['tipo'];
                $idItem = $it['id'];

                // Descuenta el stock (atómico: falla si otra compra se llevó las unidades)
                if (!Producto::descontarStock($tipoItem, $idItem, $cantidad)) {
                    throw new \RuntimeException('sin_stock');
                }
                $stmt->execute();
            }

            $db->commit();
        } catch (\Throwable $e) {
            $db->rollback();
            throw $e;
        }

        return $codigo;
    }

    // ===== Lecturas =====

    // Pedidos esperando aprobación (globo rojo del menú)
    public static function contarPendientes()
    {
        $r = Database::consultar("SELECT COUNT(DISTINCT codigo) AS n FROM pedidos WHERE estado = 'Pendiente'");
        return (int)$r->fetch_assoc()['n'];
    }

    // Todas las líneas de un pedido (para el detalle del administrador y el comprobante)
    public static function lineas($codigo)
    {
        return Database::consultar("SELECT * FROM pedidos WHERE codigo = ? ORDER BY id", 's', [$codigo])->fetch_all(MYSQLI_ASSOC);
    }

    // Líneas de un pedido ENTREGADO que pertenece a ese cliente (para su comprobante)
    public static function lineasEntregadasDeCliente($codigo, $usuarioId)
    {
        return Database::consultar(
            "SELECT * FROM pedidos WHERE codigo = ? AND usuario_id = ? AND estado = 'Entregado' ORDER BY id",
            'si',
            [$codigo, (int)$usuarioId]
        )->fetch_all(MYSQLI_ASSOC);
    }

    // Pedidos de un cliente agrupados por código, con su total y unidades
    public static function deCliente($usuarioId)
    {
        $lineas = Database::consultar(
            "SELECT id, codigo, producto, precio, cantidad, fecha, estado, fecha_estado
             FROM pedidos WHERE usuario_id = ? ORDER BY fecha DESC, id",
            'i',
            [(int)$usuarioId]
        )->fetch_all(MYSQLI_ASSOC);

        $pedidos = [];
        foreach ($lineas as $l) {
            $c = $l['codigo'];
            if (!isset($pedidos[$c])) {
                $pedidos[$c] = ['fecha' => $l['fecha'], 'estado' => $l['estado'], 'fecha_estado' => $l['fecha_estado'], 'lineas' => [], 'total' => 0, 'unidades' => 0];
            }
            $pedidos[$c]['lineas'][] = $l;
            $pedidos[$c]['total'] += $l['precio'] * $l['cantidad'];
            $pedidos[$c]['unidades'] += (int)$l['cantidad'];
        }
        return $pedidos;
    }

    // Listado de PEDIDOS para el administrador: una fila por compra completa (todos sus productos juntos)
    public static function listado($busqueda, $estado, $paginaSolicitada)
    {
        $donde = ' WHERE 1 = 1';
        $tipos = '';
        $params = [];
        if ($busqueda !== '') {
            $donde .= ' AND (codigo LIKE ? OR nombre_titular LIKE ? OR ciudad LIKE ?)';
            $tipos .= 'sss';
            $like = '%' . $busqueda . '%';
            array_push($params, $like, $like, $like);
        }
        if ($estado !== '') {
            $donde .= ' AND estado = ?';
            $tipos .= 's';
            $params[] = $estado;
        }

        // Cuántas compras hay (se agrupa por código: varias líneas con el mismo código = 1 pedido)
        $fila = Database::consultar("SELECT COUNT(*) AS n FROM (SELECT codigo FROM pedidos $donde GROUP BY codigo) AS g", $tipos, $params)->fetch_assoc();
        $pag = new Paginador((int)$fila['n'], $paginaSolicitada, self::POR_PAGINA);

        $filas = Database::consultar(
            "SELECT codigo,
                    MAX(fecha) AS ultima_fecha,
                    MAX(nombre_titular) AS cliente,
                    MAX(ciudad) AS ciudad,
                    MAX(estado) AS estado_pedido,
                    COUNT(*) AS lineas,
                    SUM(cantidad) AS unidades,
                    SUM(precio * cantidad) AS total
             FROM pedidos $donde
             GROUP BY codigo
             ORDER BY ultima_fecha DESC, codigo DESC
             LIMIT " . $pag->porPagina . " OFFSET " . $pag->desde,
            $tipos,
            $params
        )->fetch_all(MYSQLI_ASSOC);

        return ['filas' => $filas, 'pag' => $pag];
    }

    // Cuántos pedidos hay en cada estado (para los contadores de las pestañas)
    public static function conteoPorEstado()
    {
        $conteos = array_fill_keys(self::ESTADOS, 0);
        $porEstado = Database::consultar("SELECT estado, COUNT(DISTINCT codigo) AS n FROM pedidos GROUP BY estado")->fetch_all(MYSQLI_ASSOC);
        foreach ($porEstado as $c) {
            $conteos[$c['estado']] = (int)$c['n'];
        }
        return $conteos;
    }

    // Listado de COMPRAS: una fila por cada producto comprado, con totales de todo lo filtrado
    // $f = ['buscar', 'desde', 'hasta', 'estado']
    public static function compras(array $f, $paginaSolicitada)
    {
        $donde = ' WHERE 1=1';
        $tipos = '';
        $params = [];
        if ($f['buscar'] !== '') {
            $donde .= ' AND (producto LIKE ? OR nombre_titular LIKE ? OR codigo LIKE ?)';
            $tipos .= 'sss';
            $like = '%' . $f['buscar'] . '%';
            array_push($params, $like, $like, $like);
        }
        if ($f['desde'] !== '') {
            $donde .= ' AND fecha >= ?';
            $tipos .= 's';
            $params[] = $f['desde'] . ' 00:00:00';
        }
        if ($f['hasta'] !== '') {
            $donde .= ' AND fecha <= ?';
            $tipos .= 's';
            $params[] = $f['hasta'] . ' 23:59:59';
        }
        if ($f['estado'] !== '') {
            $donde .= ' AND estado = ?';
            $tipos .= 's';
            $params[] = $f['estado'];
        }

        // Totales de TODO lo filtrado (no solo de la página que se ve)
        $totales = Database::consultar(
            "SELECT COUNT(*) AS n, COALESCE(SUM(cantidad), 0) AS unidades, COALESCE(SUM(precio * cantidad), 0) AS dinero
             FROM pedidos $donde",
            $tipos,
            $params
        )->fetch_assoc();

        $pag = new Paginador((int)$totales['n'], $paginaSolicitada, self::POR_PAGINA);

        $filas = Database::consultar(
            "SELECT id, codigo, fecha, producto, nombre_titular, estado, precio, cantidad, precio * cantidad AS subtotal
             FROM pedidos $donde
             ORDER BY fecha DESC, id DESC
             LIMIT " . $pag->porPagina . " OFFSET " . $pag->desde,
            $tipos,
            $params
        )->fetch_all(MYSQLI_ASSOC);

        return [
            'filas'    => $filas,
            'pag'      => $pag,
            'unidades' => (int)$totales['unidades'],
            'dinero'   => $totales['dinero']
        ];
    }
}
