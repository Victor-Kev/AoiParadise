<?php
// Cuerpo del comprobante de un pedido (administrador o cliente).
// Variables: $filas, $cab, $total, $unidades, $esCliente
$estado = isset($cab['estado']) ? $cab['estado'] : '';
?>
<h2>Datos del cliente</h2>
<table class="datos">
<tr><td><b>Cliente:</b></td><td><?= e($cab['nombre_titular']) ?></td></tr>
<tr><td><b>Dirección:</b></td><td><?= e($cab['direccion']) ?></td></tr>
<tr><td><b>Ciudad:</b></td><td><?= e($cab['ciudad']) ?></td></tr>
<tr><td><b>Fecha del pedido:</b></td><td><?= e(date('d/m/Y H:i', strtotime($cab['fecha']))) ?></td></tr>
<?php if ($esCliente): ?>
<tr><td><b>Estado:</b></td><td>Entregado<?= !empty($cab['fecha_estado']) ? ' (el ' . e(date('d/m/Y H:i', strtotime($cab['fecha_estado']))) . ')' : '' ?></td></tr>
<?php else: ?>
<tr><td><b>Estado:</b></td><td><?= e($estado) ?><?= !empty($cab['fecha_estado']) ? ' (desde el ' . e(date('d/m/Y H:i', strtotime($cab['fecha_estado']))) . ')' : '' ?></td></tr>
<?php endif; ?>
</table>

<h2>Productos comprados</h2>
<table><thead><tr>
<th style="width:55%">Producto</th><th class="der" style="width:10%">Cant.</th>
<th class="der" style="width:17%">Precio</th><th class="der" style="width:18%">Subtotal</th>
</tr></thead><tbody>
<?php foreach ($filas as $i => $f): ?>
<tr<?= $i % 2 ? ' class="par"' : '' ?>><td><?= e($f['producto']) ?></td><td class="der"><?= (int)$f['cantidad'] ?></td><td class="der"><?= number_format($f['precio'], 2) ?></td><td class="der"><?= number_format($f['cantidad'] * $f['precio'], 2) ?></td></tr>
<?php endforeach; ?>
<tr class="total"><td>TOTAL (<?= (int)$unidades ?> unidades)</td><td></td><td></td><td class="der">Bs <?= number_format($total, 2) ?></td></tr>
</tbody></table>
<p class="nota"><?= (!$esCliente && $estado === 'Pendiente') ? 'Este pedido está pendiente de aprobación por la tienda. ' : '' ?><?= (!$esCliente && $estado === 'Rechazado') ? 'Este pedido fue rechazado: no representa una venta. ' : '' ?>Gracias por tu compra en AoiParadise.</p>
