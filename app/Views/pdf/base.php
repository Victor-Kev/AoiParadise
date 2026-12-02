<?php
// Página común de los PDF. Variables: $titulo, $subtitulo, $cuerpo (HTML ya armado), $estilos (CSS)
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><style><?= $estilos ?></style></head><body>
<header><div class="marca">Aoi<b>Paradise</b></div><div class="linea"></div></header>
<footer>AoiParadise - Generado el <?= date('d/m/Y H:i') ?></footer>
<h1><?= e($titulo) ?></h1><p class="sub"><?= e($subtitulo) ?></p>
<?= $cuerpo ?>
</body></html>
