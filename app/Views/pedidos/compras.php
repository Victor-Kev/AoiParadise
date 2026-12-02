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

    <?php if ($rangoInvertido): ?>
        <div class="alert alert-warning text-center mx-auto aviso" role="alert">
            La fecha "desde" es posterior a la fecha "hasta": no hay resultados posibles.
        </div>
    <?php endif; ?>

    <form method="GET" action="index.php" class="filtros-listado">
        <?= campoRuta('admin/compras') ?>
        <div class="campo campo-texto">
            <label class="form-label mb-0" for="fBuscar">Buscar</label>
            <input type="text" name="buscar" id="fBuscar" class="form-control" value="<?= e($busqueda) ?>"
                   placeholder="Producto, cliente o código...">
        </div>
        <div class="campo">
            <label class="form-label mb-0" for="fDesde">Desde</label>
            <input type="date" name="desde" id="fDesde" class="form-control" value="<?= e($desde) ?>">
        </div>
        <div class="campo">
            <label class="form-label mb-0" for="fHasta">Hasta</label>
            <input type="date" name="hasta" id="fHasta" class="form-control" value="<?= e($hasta) ?>">
        </div>
        <div class="campo">
            <label class="form-label mb-0" for="fEstado">Estado</label>
            <select name="estado" id="fEstado" class="form-select">
                <option value="">Todos</option>
                <?php foreach (\App\Models\Pedido::ESTADOS as $e): ?>
                    <option value="<?= $e ?>" <?= $estado === $e ? 'selected' : '' ?>><?= $e ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-aoi"><?= icono('buscar', 16) ?> Filtrar</button>
        <a href="<?= enlace('admin/compras') ?>" class="btn btn-aoi-outline">Limpiar</a>
    </form>

    <!-- Totales de todo lo que cumple los filtros -->
    <div class="resumen-listado">
        <div class="dato-resumen"><small>Compras (líneas)</small><strong><?= $pag->total ?></strong></div>
        <div class="dato-resumen"><small>Unidades vendidas</small><strong><?= (int)$unidadesTotal ?></strong></div>
        <div class="dato-resumen"><small>Dinero total</small><strong>Bs <?= number_format($dineroTotal, 2) ?></strong></div>
    </div>

    <?php if (empty($filas) && !$error): ?>
        <div class="estado-vacio">
            <?= icono('caja', 40) ?>
            <p class="mb-0">No se encontraron compras con esos filtros</p>
        </div>
    <?php elseif (!empty($filas)): ?>
        <div class="table-responsive">
            <table class="table table-aoi align-middle mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th><th>Pedido</th><th>Estado</th><th>Producto</th><th>Cliente</th>
                        <th class="text-end">Precio</th><th class="text-end">Cant.</th><th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $f): ?>
                        <tr>
                            <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime($f['fecha']))) ?></td>
                            <td><a class="codigo-pedido" href="<?= enlace('admin/pedidos/ver', ['codigo' => $f['codigo']]) ?>"><?= e($f['codigo']) ?></a></td>
                            <td><?= insigniaEstado($f['estado']) ?></td>
                            <td class="fw-semibold"><?= e($f['producto']) ?></td>
                            <td><?= e($f['nombre_titular']) ?></td>
                            <td class="text-end text-nowrap">Bs <?= number_format($f['precio'], 2) ?></td>
                            <td class="text-end"><?= (int)$f['cantidad'] ?></td>
                            <td class="text-end text-nowrap fw-bold">Bs <?= number_format($f['subtotal'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pie-tabla">
            <span class="contador">
                Mostrando <?= $pag->desde + 1 ?>–<?= $pag->desde + count($filas) ?>
                de <?= $pag->total ?> <?= $pag->total === 1 ? 'compra' : 'compras' ?>
            </span>
            <?php paginacion($pag->pagina, $pag->totalPaginas, 'admin/compras', $filtros); ?>
        </div>
    <?php endif; ?>
</main>

