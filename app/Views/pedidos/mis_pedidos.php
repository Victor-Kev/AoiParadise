<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center mx-auto aviso" role="alert">
            No se pudieron leer tus pedidos. Revisa que la base de datos esté actualizada (base_de_datos/actualizacion_clientes.sql).
        </div>
    <?php elseif (empty($pedidos)): ?>
        <div class="estado-vacio">
            <?= icono('caja', 40) ?>
            <p class="mb-3">Todavía no tienes pedidos</p>
            <a href="<?= enlace('mangas') ?>" class="btn btn-aoi">Ver mangas</a>
            <a href="<?= enlace('figuras') ?>" class="btn btn-aoi-outline">Ver figuras</a>
        </div>
    <?php endif; ?>

    <?php foreach ($pedidos as $codigo => $p): ?>
        <div class="card card-body form-aoi p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div>
                    <span class="codigo-pedido"><?= e($codigo) ?></span>
                    <small class="text-muted ms-2"><?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?></small>
                </div>
                <?= insigniaEstado($p['estado']) ?>
            </div>
            <p class="mb-3 text-muted"><?= e(isset($mensajesEstado[$p['estado']]) ? $mensajesEstado[$p['estado']] : '') ?></p>

            <div class="table-responsive">
                <table class="table table-aoi align-middle mb-0">
                    <thead>
                        <tr><th>Producto</th><th class="text-end">Precio</th><th class="text-end">Cant.</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($p['lineas'] as $l): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($l['producto']) ?></td>
                                <td class="text-end text-nowrap">Bs <?= number_format($l['precio'], 2) ?></td>
                                <td class="text-end"><?= (int)$l['cantidad'] ?></td>
                                <td class="text-end text-nowrap">Bs <?= number_format($l['precio'] * $l['cantidad'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <div class="fw-bold" style="color: var(--aoi-naranja-osc);">Total: Bs <?= number_format($p['total'], 2) ?></div>
                <?php if ($p['estado'] === 'Entregado'): ?>
                    <div class="d-flex gap-2">
                        <a class="btn btn-aoi btn-sm" href="<?= enlace('comprobante', ['cod' => $codigo]) ?>" target="_blank" rel="noopener">Ver comprobante</a>
                        <a class="btn btn-aoi-outline btn-sm" href="<?= enlace('comprobante', ['cod' => $codigo, 'descargar' => 1]) ?>">Descargar PDF</a>
                    </div>
                <?php else: ?>
                    <small class="text-muted">El comprobante estará disponible cuando el pedido sea entregado.</small>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</main>

