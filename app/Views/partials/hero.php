<?php
// Banner de cada sección. Variables: $etiqueta, $titulo, $texto
?>
<section class="hero">
    <div class="container-xl">
        <span class="hero-etiqueta"><?= e($etiqueta) ?></span>
        <h1 class="hero-titulo"><?= e($titulo) ?></h1>
        <p class="hero-texto"><?= e($texto) ?></p>
    </div>
</section>
