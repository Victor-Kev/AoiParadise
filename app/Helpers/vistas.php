<?php
// Ayudas para dibujar los estados de un pedido en las vistas.

use App\Models\Pedido;

// Etiqueta de color con el estado (Pendiente, Aprobado, Rechazado, Entregado)
function insigniaEstado($estado)
{
    $clases = [
        'Pendiente' => 'estado-pendiente',
        'Aprobado'  => 'estado-aprobado',
        'Rechazado' => 'estado-rechazado',
        'Entregado' => 'estado-entregado'
    ];
    $clase = isset($clases[$estado]) ? $clases[$estado] : 'estado-pendiente';
    return '<span class="estado ' . $clase . '">' . e($estado) . '</span>';
}

// Botones (uno por cada cambio de estado permitido) para el administrador.
// $volver = dirección a la que se regresa después, ej: url('admin/pedidos', ['estado' => 'Pendiente'])
function botonesCambioEstado($codigo, $estadoActual, $volver)
{
    $textos = ['Aprobado' => 'Aprobar', 'Rechazado' => 'Rechazar', 'Entregado' => 'Marcar entregado', 'Pendiente' => 'Volver a pendiente'];
    $clases = ['Aprobado' => 'btn-estado-aprobar', 'Rechazado' => 'btn-estado-rechazar', 'Entregado' => 'btn-estado-entregar', 'Pendiente' => 'btn-admin'];

    $html = '';
    foreach (Pedido::transiciones($estadoActual) as $destino) {
        $confirma = ($destino === 'Rechazado') ? ' onsubmit="return confirm(\'¿Rechazar este pedido?\')"' : '';
        $html .= '<form method="POST" action="' . enlace('admin/pedidos/estado') . '"' . $confirma . '>'
               . '<input type="hidden" name="codigo" value="' . e($codigo) . '">'
               . '<input type="hidden" name="estado" value="' . e($destino) . '">'
               . '<input type="hidden" name="volver" value="' . e($volver) . '">'
               . '<button type="submit" class="btn btn-sm ' . $clases[$destino] . '">' . $textos[$destino] . '</button>'
               . '</form>';
    }
    return $html;
}

// Atajos para las vistas: descuento y precio final de un producto
function descuentoVigente($fila)
{
    return \App\Models\Producto::descuentoVigente($fila);
}

function precioFinal($fila)
{
    return \App\Models\Producto::precioFinal($fila);
}
