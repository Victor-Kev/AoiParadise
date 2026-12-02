<?php
// Cuerpo del catálogo de productos. Variable: $productos
?>
<?php if (empty($productos)): ?>
<p class="nota">No hay productos para mostrar.</p>
<?php else: ?>
<table><thead><tr>
<th style="width:14%">Tipo</th><th style="width:38%">Título</th><th style="width:34%">Detalle</th><th class="der" style="width:14%">Precio (Bs)</th>
</tr></thead><tbody>
<?php foreach ($productos as $i => $p): ?>
<tr<?= $i % 2 ? ' class="par"' : '' ?>><td><?= e($p['tipo']) ?></td><td><?= e($p['titulo']) ?></td><td><?= e($p['detalle']) ?></td><td class="der"><?= number_format($p['precio'], 2) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
