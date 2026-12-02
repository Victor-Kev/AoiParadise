<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center mx-auto aviso" role="alert">
            No se pudo leer el stock. Revisa que la base esté actualizada (database/aoiparadise.sql).
        </div>
    <?php endif; ?>

    <?php if (empty($filas) && !$error): ?>
        <div class="estado-vacio">
            <?= icono('caja', 40) ?>
            <p class="mb-0">Todo en orden: ningún producto tiene stock bajo</p>
        </div>
    <?php elseif (!empty($filas)): ?>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge text-bg-danger fs-6"><?= $agotados ?> agotado<?= $agotados === 1 ? '' : 's' ?></span>
            <span class="badge text-bg-warning fs-6"><?= $bajos ?> con stock bajo</span>
        </div>

        <div class="table-responsive">
            <table class="table table-aoi align-middle mb-0">
                <thead>
                    <tr>
                        <th>Imagen</th><th>Tipo</th><th>Título</th><th class="text-center">Stock</th><th class="text-end">Reponer</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $f): ?>
                        <?php $s = (int)$f['stock']; ?>
                        <tr>
                            <td><img src="<?= e($f['imagen']) ?>" alt="" class="miniatura" loading="lazy"></td>
                            <td><span class="item-tipo"><?= $tipos[$f['tipo']][0] ?></span></td>
                            <td class="fw-semibold">
                                <?= e($f['titulo']) ?>
                                <div><small class="text-muted"><?= e($f['detalle']) ?></small></div>
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-<?= $s <= 0 ? 'danger' : 'warning' ?>"><?= $s <= 0 ? 'Agotado' : $s . ($s === 1 ? ' unidad' : ' unidades') ?></span>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="<?= enlace('admin/stock/reponer') ?>" class="d-inline-flex gap-2 align-items-center justify-content-end">
                                    <input type="hidden" name="tipo" value="<?= $f['tipo'] ?>">
                                    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                                    <input type="number" name="cantidad" value="10" min="1" max="999" step="1"
                                           class="form-control form-control-sm" style="width: 84px;" required aria-label="Unidades a reponer">
                                    <button type="submit" class="btn btn-aoi btn-sm">Reponer</button>
                                    <a class="btn btn-admin btn-sm" title="Editar el producto"
                                       href="<?= enlace($tipos[$f['tipo']][1], ['buscar' => $f['titulo']]) ?>"><?= icono('lapiz', 15) ?></a>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

