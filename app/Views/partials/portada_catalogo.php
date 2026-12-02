<?php
// Portada de las páginas de catálogo (mangas, figuras, productos).
// Variables: $etiqueta, $titulo, $texto, $imagen y $activa (ruta de la categoría actual)
$categorias = ['mangas' => 'Mangas', 'figuras' => 'Figuras', 'productos' => 'Productos'];
?>
<section class="cat-portada" style="background-image: url('<?= e($imagen) ?>');">
    <div class="container-xl">
        <span class="cat-etiqueta"><?= e($etiqueta) ?></span>
        <h1 class="cat-titulo"><?= e($titulo) ?></h1>
        <p class="cat-texto"><?= e($texto) ?></p>
        <div class="cat-pills">
            <?php foreach ($categorias as $ruta => $nombre): ?>
                <a href="<?= enlace($ruta) ?>" class="cat-pill <?= $activa === $ruta ? 'activa' : '' ?>"><?= e($nombre) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
