<?php
// Cuerpo del ranking de productos más vendidos. Variable: $ranking
?>
<?php if (empty($ranking)): ?>
<p class="nota">No hay ventas registradas en este periodo.</p>
<?php else: ?>
<?php $maximo = max(1, (int)$ranking[0]['unidades']); ?>
<table><thead><tr>
<th class="cen" style="width:6%">#</th><th style="width:38%">Producto</th>
<th class="der" style="width:10%">Pedidos</th><th class="der" style="width:11%">Unidades</th>
<th class="der" style="width:14%">Total (Bs)</th><th style="width:21%">Gráfico</th>
</tr></thead><tbody>
<?php foreach ($ranking as $i => $r): ?>
<?php $porcentaje = max(3, round(((int)$r['unidades'] / $maximo) * 100));   // la más vendida ocupa todo el ancho ?>
<tr<?= $i % 2 ? ' class="par"' : '' ?>><td class="cen"><?= $i + 1 ?></td><td><?= e($r['producto']) ?></td><td class="der"><?= (int)$r['pedidos'] ?></td><td class="der"><?= (int)$r['unidades'] ?></td><td class="der"><?= number_format($r['total'], 2) ?></td><td><div class="barra" style="width:<?= $porcentaje ?>%"></div></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
