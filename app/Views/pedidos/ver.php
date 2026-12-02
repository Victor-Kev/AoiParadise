<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <div class="barra-estado-pedido">
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= enlace('admin/pedidos') ?>" class="btn btn-aoi-outline">&laquo; Volver a pedidos</a>
            <a href="<?= enlace('admin/reportes/pedido', ['cod' => $codigo]) ?>" target="_blank" class="btn btn-admin">Comprobante en PDF</a>
        </div>
        <!-- El administrador aprueba, rechaza o marca como entregado -->
        <div class="acciones-pedido">
            <?= botonesCambioEstado($codigo, $estadoActual, url('admin/pedidos/ver', ['codigo' => $codigo])) ?>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-body form-aoi p-4">
                <h2 class="h5 mb-3" style="color: var(--aoi-naranja-osc); font-weight: 800;">Datos del pedido</h2>
                <p class="mb-2"><small class="text-muted d-block">Código</small><span class="codigo-pedido"><?= e($codigo) ?></span></p>
                <p class="mb-2"><small class="text-muted d-block">Estado</small><?= insigniaEstado($estadoActual) ?>
                    <?php if (!empty($cabecera['fecha_estado'])): ?>
                        <small class="text-muted d-block mt-1">Actualizado el <?= e(date('d/m/Y H:i', strtotime($cabecera['fecha_estado']))) ?></small>
                    <?php endif; ?>
                </p>
                <p class="mb-2"><small class="text-muted d-block">Fecha</small><?= e(date('d/m/Y H:i', strtotime($cabecera['fecha']))) ?></p>
                <p class="mb-2"><small class="text-muted d-block">Cliente</small><?= e($cabecera['nombre_titular']) ?></p>
                <p class="mb-2"><small class="text-muted d-block">Dirección de envío</small><?= e($cabecera['direccion']) ?></p>
                <p class="mb-0"><small class="text-muted d-block">Ciudad</small><?= e($cabecera['ciudad']) ?></p>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="table-responsive">
                <table class="table table-aoi align-middle mb-0">
                    <thead>
                        <tr><th>Producto</th><th class="text-end">Precio</th><th class="text-end">Cantidad</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lineas as $l): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($l['producto']) ?></td>
                                <td class="text-end text-nowrap">Bs <?= number_format($l['precio'], 2) ?></td>
                                <td class="text-end"><?= (int)$l['cantidad'] ?></td>
                                <td class="text-end text-nowrap">Bs <?= number_format($l['precio'] * $l['cantidad'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th><th></th>
                            <th class="text-end"><?= $unidades ?></th>
                            <th class="text-end text-nowrap" style="color: var(--aoi-naranja-osc);">Bs <?= number_format($total, 2) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</main>

