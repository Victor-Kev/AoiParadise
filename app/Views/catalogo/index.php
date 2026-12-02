<?php
parcial('portada_catalogo', [
    'etiqueta' => 'Catálogo',
    'titulo'   => $textos['titulo'],
    'texto'    => $textos['texto'],
    'imagen'   => $textos['portada'],
    'activa'   => $ruta
]);
?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert">
            <?= e($aviso[1]) ?>
        </div>
    <?php endif; ?>

    <!-- Barra de herramientas: buscador + contador + (solo admin) botón de añadir -->
    <div class="barra-herramientas">
        <form method="GET" action="index.php" class="buscador-pro">
            <?= campoRuta($ruta) ?>
            <span class="buscador-icono"><?= icono('buscar', 18) ?></span>
            <input type="text" name="buscar" class="form-control"
                   value="<?= e($busqueda) ?>"
                   placeholder="<?= e($textos['buscador']) ?>">
            <button class="btn btn-aoi" type="submit">Buscar</button>
        </form>

        <div class="barra-derecha">
            <span class="contador"><?= $total ?> <?= $total === 1 ? $textos['singular'] : $textos['plural'] ?></span>
            <?php if (esAdmin()): ?>
                <span class="chip-admin"><?= icono('escudo', 15) ?> Modo administrador</span>
                <button type="button" class="btn btn-aoi" data-bs-toggle="modal" data-bs-target="#modalProducto">
                    <?= icono('mas', 16) ?> Añadir <?= e($textos['singular']) ?>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($total === 0): ?>
        <div class="estado-vacio">
            <?= icono('caja', 40) ?>
            <p class="mb-0">No se encontraron resultados para "<?= e($busqueda) ?>"</p>
        </div>
    <?php endif; ?>

    <!-- Catálogo -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <?php foreach ($items as $item): ?>
            <div class="col">
                <article class="card producto h-100">
                    <?php $desc = descuentoVigente($item); $final = precioFinal($item); ?>
                    <div class="producto-imagen <?= e($textos['claseImagen']) ?>">
                        <img src="<?= e($item['imagen']) ?>" alt="<?= e($item['titulo']) ?>" loading="lazy">
                        <span class="producto-badge"><?= e($item[$campo]) ?></span>
                        <?php if ($desc > 0): ?><span class="oferta">-<?= $desc ?>%</span><?php endif; ?>
                    </div>

                    <div class="producto-cuerpo">
                        <h3 class="producto-titulo"><?= e($item['titulo']) ?></h3>
                        <div class="producto-precio"><small>Bs</small> <?= number_format($final, 2) ?><?php if ($desc > 0): ?> <span class="precio-antes">Bs <?= number_format($item['precio'], 2) ?></span><?php endif; ?></div>
                        <?php $stock = (int)$item['stock']; ?>
                        <div class="mb-2">
                            <?php if ($stock <= 0): ?>
                                <span class="badge text-bg-danger">Agotado</span>
                            <?php elseif ($stock <= 3): ?>
                                <span class="badge text-bg-warning">¡Últimas <?= $stock ?> <?= $stock === 1 ? 'unidad' : 'unidades' ?>!</span>
                            <?php else: ?>
                                <span class="badge text-bg-success">Stock: <?= $stock ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="mt-auto">
                            <?php if (!esAdmin()): ?>
                                <!-- CLIENTE (o visitante): comprar y añadir al carrito -->
                                <div class="d-flex gap-2">
                                    <?php if (!estaLogueado()): ?>
                                        <!-- Visitante: para comprar debe iniciar sesión o crear su cuenta -->
                                        <a href="<?= enlace('login', ['volver' => $ruta, 'msg' => 'login_compra']) ?>" class="btn btn-aoi flex-grow-1 <?= $stock <= 0 ? 'disabled' : '' ?>"><?= $stock <= 0 ? 'Agotado' : 'Comprar' ?></a>
                                    <?php else: ?>
                                    <button type="button" class="btn btn-aoi flex-grow-1"
                                            <?= $stock <= 0 ? 'disabled' : '' ?>
                                            data-bs-toggle="modal" data-bs-target="#modalCompra"
                                            data-id="<?= (int)$item['id'] ?>"
                                            data-titulo="<?= e($item['titulo']) ?>"
                                            data-precio="<?= number_format($final, 2) ?>"
                                            data-imagen="<?= e($item['imagen']) ?>"><?= $stock <= 0 ? 'Agotado' : 'Comprar' ?></button>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= enlace('carrito/agregar') ?>" class="d-flex">
                                        <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                        <button type="submit" class="btn btn-aoi-outline" <?= $stock <= 0 ? 'disabled' : '' ?>
                                                title="Añadir al carrito" aria-label="Añadir al carrito"><?= icono('carrito', 18) ?></button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <!-- ADMIN: editar (U - UPDATE) y eliminar (D - DELETE) -->
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-admin flex-fill"
                                            data-bs-toggle="modal" data-bs-target="#modalProducto"
                                            data-id="<?= (int)$item['id'] ?>"
                                            data-titulo="<?= e($item['titulo']) ?>"
                                            data-campo="<?= e($item[$campo]) ?>"
                                            data-precio="<?= e($item['precio']) ?>"
                                            data-stock="<?= $stock ?>"
                                            data-descuento="<?= (int)$item['descuento'] ?>"
                                            data-hasta="<?= e((string)$item['descuento_hasta']) ?>"
                                            data-imagen="<?= e($item['imagen']) ?>"><?= icono('lapiz', 15) ?> Editar</button>

                                    <!-- Delete va por POST (más seguro que un link GET) -->
                                    <form method="POST" action="<?= enlace($ruta . '/eliminar') ?>" class="d-flex flex-fill"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar este producto?')">
                                        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                        <button type="submit" class="btn btn-admin btn-admin-peligro flex-fill"><?= icono('papelera', 15) ?> Eliminar</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>

        <!-- Tarjeta "+" (C - CREATE): SOLO administrador -->
        <?php if ($busqueda === '' && esAdmin()): ?>
            <div class="col">
                <button type="button" class="tarjeta-agregar w-100 h-100"
                        data-bs-toggle="modal" data-bs-target="#modalProducto">
                    <?= icono('mas', 40) ?>
                    <span>Añadir <?= e($textos['singular']) ?></span>
                </button>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php if (!esAdmin() && estaLogueado()): ?>
    <!-- Modal de compra: solo para clientes con sesión -->
    <?php parcial('modal_compra', ['tipo' => $tipo]); ?>
<?php endif; ?>

<?php if (esAdmin()): ?>
<!-- ===== MODAL CREAR / EDITAR ===== -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= enlace($ruta . '/guardar') ?>" enctype="multipart/form-data" class="modal-content">
            <!-- id vacío = modo CREAR | id con número = modo EDITAR -->
            <input type="hidden" name="id" id="productoId">

            <div class="modal-header">
                <h5 class="modal-title" id="productoTitulo"><?= e($textos['nuevo']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" id="productoNombre" maxlength="150" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?= e($textos['etiqueta']) ?></label>
                    <input type="text" name="<?= e($campo) ?>" id="productoCampo" maxlength="<?= (int)$textos['maxDetalle'] ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Precio (Bs)</label>
                    <input type="number" name="precio" id="productoPrecio" step="0.5" min="0.5" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stock (unidades)</label>
                    <input type="number" name="stock" id="productoStock" step="1" min="0" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Descuento (%)</label>
                        <input type="number" name="descuento" id="productoDescuento" step="1" min="0" max="90" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Válido hasta <small class="text-muted">(opcional)</small></label>
                        <input type="date" name="descuento_hasta" id="productoHasta" class="form-control">
                    </div>
                </div>
                <div class="mb-1">
                    <label class="form-label">Imagen</label>
                    <!-- Abre el explorador de archivos del computador -->
                    <input type="file" name="imagen_archivo" id="productoArchivo" accept="image/*" class="form-control">
                    <div class="form-text" id="productoAyuda"></div>
                    <img id="productoVista" class="vista-previa mt-2 d-none" alt="Vista previa">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-aoi-outline" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-aoi" id="productoBoton">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
// Cuando Bootstrap abre el modal, e.relatedTarget es el botón que lo abrió
// (el botón/tarjeta "Añadir" o un botón "Editar"). De ahí leemos los data-...
var modalProducto = document.getElementById('modalProducto');
var archivo = document.getElementById('productoArchivo');
var vista = document.getElementById('productoVista');

modalProducto.addEventListener('show.bs.modal', function (e) {
    var b = e.relatedTarget;
    var editando = b.dataset.id !== undefined;   // los botones "Añadir" no tienen data-id => crear

    document.getElementById('productoId').value     = editando ? b.dataset.id : '';
    document.getElementById('productoNombre').value = editando ? b.dataset.titulo : '';
    document.getElementById('productoCampo').value  = editando ? b.dataset.campo : '';
    document.getElementById('productoPrecio').value = editando ? b.dataset.precio : '';
    document.getElementById('productoStock').value  = editando ? b.dataset.stock : 10;
    document.getElementById('productoDescuento').value = editando ? b.dataset.descuento : 0;
    document.getElementById('productoHasta').value  = editando ? b.dataset.hasta : '';
    document.getElementById('productoTitulo').textContent = editando ? 'Editar <?= e($textos['singular']) ?>' : '<?= e($textos['nuevo']) ?>';
    document.getElementById('productoBoton').textContent  = editando ? 'Guardar cambios' : 'Guardar <?= e($textos['singular']) ?>';

    // Imagen: obligatoria al crear, opcional al editar (si no eligen otra se conserva la actual)
    archivo.value = '';
    archivo.required = !editando;
    document.getElementById('productoAyuda').textContent = editando
        ? 'Si no eliges otra imagen, se conserva la actual.'
        : 'Elige una imagen de tu computadora (JPG, PNG, WEBP o GIF, máx. 3 MB).';
    if (editando) { vista.src = b.dataset.imagen; vista.classList.remove('d-none'); }
    else { vista.removeAttribute('src'); vista.classList.add('d-none'); }
});

// Vista previa de la imagen elegida, antes de guardar
archivo.addEventListener('change', function () {
    if (this.files.length) {
        vista.src = URL.createObjectURL(this.files[0]);
        vista.classList.remove('d-none');
    }
});
</script>
<?php endif; ?>

