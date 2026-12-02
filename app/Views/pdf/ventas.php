<?php
// Cuerpo del reporte de ventas. Variables: $resumen, $porDia, $detalle
?>
<table class="tarjetas"><tr>
<td><span>Pedidos</span><strong><?= (int)$resumen['pedidos'] ?></strong></td>
<td><span>Productos vendidos</span><strong><?= (int)$resumen['unidades'] ?></strong></td>
<td><span>Total vendido</span><strong>Bs <?= number_format($resumen['total'], 2) ?></strong></td>
</tr></table>

<?php if (empty($detalle)): ?>
<p class="nota">No hay ventas registradas en este periodo.</p>
<?php else: ?>
    <?php if (count($porDia) > 1): /* Ventas por día (solo si hay más de un día) */ ?>
    <h2>Ventas por día</h2>
    <table><thead><tr>
    <th>Fecha</th><th class="der">Pedidos</th><th class="der">Unidades</th><th class="der">Total (Bs)</th>
    </tr></thead><tbody>
    <?php foreach ($porDia as $i => $d): ?>
    <tr<?= $i % 2 ? ' class="par"' : '' ?>><td><?= date('d/m/Y', strtotime($d['dia'])) ?></td><td class="der"><?= (int)$d['pedidos'] ?></td><td class="der"><?= (int)$d['unidades'] ?></td><td class="der"><?= number_format($d['total'], 2) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <?php endif; ?>

<h2>Detalle de compras</h2>
<table><thead><tr>
<th style="width:16%">Fecha</th><th style="width:22%">Cliente</th><th style="width:30%">Producto</th>
<th class="der" style="width:8%">Cant.</th><th class="der" style="width:11%">Precio</th><th class="der" style="width:13%">Subtotal</th>
</tr></thead><tbody>
<?php foreach ($detalle as $i => $d): ?>
<tr<?= $i % 2 ? ' class="par"' : '' ?>><td><?= date('d/m/Y H:i', strtotime($d['fecha'])) ?></td><td><?= e($d['nombre_titular']) ?></td><td><?= e($d['producto']) ?></td><td class="der"><?= (int)$d['cantidad'] ?></td><td class="der"><?= number_format($d['precio'], 2) ?></td><td class="der"><?= number_format($d['subtotal'], 2) ?></td></tr>
<?php endforeach; ?>
<tr class="total"><td colspan="3">TOTAL</td><td class="der"><?= (int)$resumen['unidades'] ?></td><td></td><td class="der"><?= number_format($resumen['total'], 2) ?></td></tr>
</tbody></table>
<?php endif; ?>
