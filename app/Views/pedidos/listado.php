<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center mx-auto aviso" role="alert">
            No se pudo leer la tabla de pedidos. Revisa que la base de datos esté importada (database/aoiparadise.sql).
        </div>
    <?php endif; ?>

    <!-- Pestañas por estado, con la cantidad de pedidos de cada uno -->
    <div class="chips-estado">
        <a href="<?= enlace('admin/pedidos', $busqueda !== '' ? ['buscar' => $busqueda] : []) ?>"
           class="chip <?= $estado === '' ? 'activo' : '' ?>">Todos <span><?= array_sum($conteos) ?></span></a>
        <?php foreach (\App\Models\Pedido::ESTADOS as $e): ?>
            <a href="<?= enlace('admin/pedidos', array_filter(['estado' => $e, 'buscar' => $busqueda])) ?>"
               class="chip <?= $estado === $e ? 'activo' : '' ?>"><?= $e ?>s <span><?= $conteos[$e] ?></span></a>
        <?php endforeach; ?>
    </div>

    <form method="GET" action="index.php" class="filtros-listado">
        <?= campoRuta('admin/pedidos') ?>
        <?php if ($estado !== ''): ?><input type="hidden" name="estado" value="<?= e($estado) ?>"><?php endif; ?>
        <div class="campo campo-texto">
            <label class="form-label mb-0" for="fBuscar">Buscar</label>
            <input type="text" name="buscar" id="fBuscar" class="form-control" value="<?= e($busqueda) ?>"
                   placeholder="Código, cliente o ciudad...">
        </div>
        <button type="submit" class="btn btn-aoi"><?= icono('buscar', 16) ?> Filtrar</button>
        <a href="<?= enlace('admin/pedidos') ?>" class="btn btn-aoi-outline">Limpiar</a>
    </form>

    <?php if (empty($filas) && !$error): ?>
        <div class="estado-vacio">
            <?= icono('caja', 40) ?>
            <p class="mb-0">No se encontraron pedidos</p>
        </div>
    <?php elseif (!empty($filas)): ?>
        <div class="table-responsive">
            <table class="table table-aoi align-middle mb-0">
                <thead>
                    <tr>
                        <th>Código</th><th>Fecha</th><th>Cliente</th><th>Ciudad</th><th>Estado</th>
                        <th class="text-end">Unidades</th><th class="text-end">Total</th><th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $f): ?>
                        <tr>
                            <td><span class="codigo-pedido"><?= e($f['codigo']) ?></span></td>
                            <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime($f['ultima_fecha']))) ?></td>
                            <td><?= e($f['cliente']) ?></td>
                            <td><?= e($f['ciudad']) ?></td>
                            <td><?= insigniaEstado($f['estado_pedido']) ?></td>
                            <td class="text-end">
                                <?= (int)$f['unidades'] ?>
                                <?php if ((int)$f['lineas'] > 1): ?>
                                    <small class="text-muted">(<?= (int)$f['lineas'] ?> productos)</small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap fw-bold">Bs <?= number_format($f['total'], 2) ?></td>
                            <td class="text-end">
                                <div class="acciones-pedido">
                                    <?= botonesCambioEstado($f['codigo'], $f['estado_pedido'], url('admin/pedidos', $filtros + ['pagina' => $pag->pagina])) ?>
                                    <a class="btn btn-admin btn-sm" href="<?= enlace('admin/pedidos/ver', ['codigo' => $f['codigo']]) ?>">Ver detalle</a>
                                    <a class="btn btn-aoi btn-sm" href="<?= enlace('admin/reportes/pedido', ['cod' => $f['codigo']]) ?>" target="_blank" rel="noopener"
                                       title="Generar comprobante en PDF">Comprobante PDF</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pie-tabla">
            <span class="contador">
                Mostrando <?= $pag->desde + 1 ?>–<?= $pag->desde + count($filas) ?>
                de <?= $pag->total ?> <?= $pag->total === 1 ? 'pedido' : 'pedidos' ?>
            </span>
            <?php paginacion($pag->pagina, $pag->totalPaginas, 'admin/pedidos', $filtros); ?>
        </div>
    <?php endif; ?>
</main>

