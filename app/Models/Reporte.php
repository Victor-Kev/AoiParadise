<?php
namespace App\Models;

use App\Core\Database;

// Consultas de los reportes en PDF: ventas por fechas y productos más vendidos.
class Reporte
{
    // Arma las condiciones SQL comunes. Devuelve [WHERE, tipos de bind_param, valores].
    // $estado: 'confirmados' (aprobados y entregados), 'todos', o un estado concreto.
    // Un pedido pendiente o rechazado todavía no es una venta, por eso el valor por defecto es 'confirmados'.
    private static function condiciones($desde, $hasta, $estado, $buscar = '')
    {
        $condiciones = [];
        $tipos = '';
        $valores = [];

        if ($buscar !== '') {
            $condiciones[] = "(nombre_titular LIKE ? OR producto LIKE ?)";
            $like = "%" . $buscar . "%";
            $valores[] = $like;
            $valores[] = $like;
            $tipos .= 'ss';
        }
        if ($desde !== '') {
            $condiciones[] = "fecha >= ?";
            $valores[] = $desde;
            $tipos .= 's';
        }
        if ($hasta !== '') {
            $condiciones[] = "fecha < DATE_ADD(?, INTERVAL 1 DAY)";
            $valores[] = $hasta;
            $tipos .= 's';
        }
        if ($estado !== 'todos') {
            if (in_array($estado, Pedido::ESTADOS, true)) {
                $condiciones[] = "estado = ?";
                $valores[] = $estado;
                $tipos .= 's';
            } else {
                $condiciones[] = "estado IN ('Aprobado', 'Entregado')";
            }
        }

        $where = $condiciones ? 'WHERE ' . implode(' AND ', $condiciones) : '';
        return [$where, $tipos, $valores];
    }

    // Resumen general, ventas por día y detalle de cada compra
    public static function ventas($desde, $hasta, $estado, $buscar)
    {
        list($where, $tipos, $valores) = self::condiciones($desde, $hasta, $estado, $buscar);

        $resumen = Database::consultar(
            "SELECT COUNT(DISTINCT codigo) AS pedidos, COALESCE(SUM(cantidad), 0) AS unidades,
                    COALESCE(SUM(cantidad * precio), 0) AS total FROM pedidos $where",
            $tipos,
            $valores
        )->fetch_assoc();

        $porDia = Database::consultar(
            "SELECT DATE(fecha) AS dia, COUNT(DISTINCT codigo) AS pedidos, SUM(cantidad) AS unidades, SUM(cantidad * precio) AS total
             FROM pedidos $where GROUP BY DATE(fecha) ORDER BY dia",
            $tipos,
            $valores
        )->fetch_all(MYSQLI_ASSOC);

        $detalle = Database::consultar(
            "SELECT fecha, nombre_titular, producto, cantidad, precio, cantidad * precio AS subtotal
             FROM pedidos $where ORDER BY fecha, id",
            $tipos,
            $valores
        )->fetch_all(MYSQLI_ASSOC);

        return ['resumen' => $resumen, 'porDia' => $porDia, 'detalle' => $detalle];
    }

    // Ranking de los 20 productos con más unidades vendidas
    public static function masVendidos($desde, $hasta, $estado)
    {
        list($where, $tipos, $valores) = self::condiciones($desde, $hasta, $estado);

        return Database::consultar(
            "SELECT producto, SUM(cantidad) AS unidades, SUM(cantidad * precio) AS total,
                    COUNT(DISTINCT codigo) AS pedidos
             FROM pedidos $where
             GROUP BY producto
             ORDER BY unidades DESC, total DESC
             LIMIT 20",
            $tipos,
            $valores
        )->fetch_all(MYSQLI_ASSOC);
    }
}
