<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center mx-auto aviso" role="alert">
            No se pudo leer la lista de productos. Revisa que existan las tablas mangas, figuras y productos
            (database/aoiparadise.sql).
        </div>
    <?php endif; ?>

    <form method="GET" action="index.php" class="filtros-listado">
        <?= campoRuta('admin/productos') ?>
        <div class="campo">
            <label class="form-label mb-0" for="fTipo">Tipo</label>
            <select name="tipo" id="fTipo" class="form-select">
                <option value="">Todos</option>
                <?php foreach ($tipos as $clave => $datos): ?>
                    <option value="<?= $clave ?>" <?= $tipo === $clave ? 'selected' : '' ?>><?= $datos[0] ?>s</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo campo-texto">
            <label class="form-label mb-0" for="fBuscar">Buscar</label>
            <input type="text" name="buscar" id="fBuscar" class="form-control" value="<?= e($busqueda) ?>"
                   placeholder="Título, género o descripción...">
        </div>
        <button type="submit" class="btn btn-aoi"><?= icono('buscar', 16) ?> Filtrar</button>
        <a href="<?= enlace('admin/productos') ?>" class="btn btn-aoi-outline">Limpiar</a>
    </form>

    <?php if (empty($filas) && !$error): ?>
        <div class="estado-vacio">
            <?= icono('caja', 40) ?>
            <p class="mb-0">No se encontraron productos con esos filtros</p>
        </div>
    <?php elseif (!empty($filas)): ?>
        <div class="table-responsive">
            <table class="table table-aoi align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Imagen</th><th>Tipo</th><th>Título</th><th>Detalle</th>
                        <th class="text-end">Precio</th><th class="text-center">Stock</th><th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $f): ?>
                        <tr>
                            <td><?= (int)$f['id'] ?></td>
                            <td><img src="<?= e($f['imagen']) ?>" alt="" class="miniatura" loading="lazy"></td>
                            <td><span class="item-tipo"><?= $tipos[$f['tipo']][0] ?></span></td>
                            <td class="fw-semibold"><?= e($f['titulo']) ?></td>
                            <td><?= e($f['detalle']) ?></td>
                            <td class="text-end text-nowrap">Bs <?= number_format($f['precio'], 2) ?></td>
                            <td class="text-center">
                                <?php $s = (int)$f['stock']; ?>
                                <span class="badge text-bg-<?= $s <= 0 ? 'danger' : ($s <= 3 ? 'warning' : 'success') ?>"><?= $s <= 0 ? 'Agotado' : $s ?></span>
                            </td>
                            <td class="text-end">
                                <!-- Lleva a la página de gestión (editar / eliminar) con el título ya buscado -->
                                <a class="btn btn-admin btn-sm"
                                   href="<?= enlace($tipos[$f['tipo']][1], ['buscar' => $f['titulo']]) ?>"><?= icono('lapiz', 15) ?> Gestionar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pie-tabla">
            <span class="contador">
                Mostrando <?= $pag->desde + 1 ?>–<?= $pag->desde + count($filas) ?>
                de <?= $pag->total ?> <?= $pag->total === 1 ? 'producto' : 'productos' ?>
            </span>
            <?php paginacion($pag->pagina, $pag->totalPaginas, 'admin/productos', $filtros); ?>
        </div>
    <?php endif; ?>
</main>

