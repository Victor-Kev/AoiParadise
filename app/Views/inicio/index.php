<!-- ===== Portada ===== -->
<section class="portada">
    <div id="carouselAnime" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselAnime" data-bs-slide-to="0" class="active" aria-label="Diapositiva 1"></button>
            <button type="button" data-bs-target="#carouselAnime" data-bs-slide-to="1" aria-label="Diapositiva 2"></button>
            <button type="button" data-bs-target="#carouselAnime" data-bs-slide-to="2" aria-label="Diapositiva 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="5000">
                <img src="imagenes/carru1.jpg" alt="Figuras exclusivas">
                <div class="portada-velo"></div>
                <div class="container-xl h-100">
                    <div class="portada-contenido">
                        <span class="portada-etiqueta">Bienvenido a AoiParadise</span>
                        <h1 class="portada-titulo">Figuras <span>exclusivas</span> para tu colección</h1>
                        <p class="portada-texto">Las mejores figuras coleccionables de tus series favoritas, en un solo lugar.</p>
                        <div class="portada-botones">
                            <a href="<?= enlace('figuras') ?>" class="btn btn-aoi">Ver figuras</a>
                            <button type="button" class="btn btn-claro" data-bs-toggle="modal" data-bs-target="#modalInfo">¿De qué trata la página?</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" data-bs-interval="5000">
                <img src="imagenes/carru2.jpg" alt="Mangas nuevos">
                <div class="portada-velo"></div>
                <div class="container-xl h-100">
                    <div class="portada-contenido">
                        <span class="portada-etiqueta">Novedades</span>
                        <h1 class="portada-titulo">Mangas <span>nuevos</span> cada semana</h1>
                        <p class="portada-texto">Descubre las últimas publicaciones y completa tu estantería.</p>
                        <div class="portada-botones">
                            <a href="<?= enlace('mangas') ?>" class="btn btn-aoi">Ver mangas</a>
                            <a href="<?= enlace('novedades') ?>" class="btn btn-claro">Ver novedades</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" data-bs-interval="5000">
                <img src="imagenes/carru3.png" alt="Ofertas especiales">
                <div class="portada-velo"></div>
                <div class="container-xl h-100">
                    <div class="portada-contenido">
                        <span class="portada-etiqueta">Ofertas</span>
                        <h1 class="portada-titulo">Descuentos por <span>tiempo limitado</span></h1>
                        <p class="portada-texto">Aprovecha precios especiales antes de que se agoten.</p>
                        <div class="portada-botones">
                            <a href="<?= !empty($ofertas) ? '#ofertas' : enlace('figuras') ?>" class="btn btn-aoi">Ver ofertas</a>
                            <a href="<?= enlace('productos') ?>" class="btn btn-claro">Ver productos</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselAnime" data-bs-slide="prev" aria-label="Anterior">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselAnime" data-bs-slide="next" aria-label="Siguiente">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<main class="container-xl pb-4">

    <!-- Beneficios -->
    <div class="beneficios">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-2">
            <div class="col"><div class="beneficio">
                <span class="beneficio-icono"><?= icono('caja', 22) ?></span>
                <div><b>Envío a tu dirección</b><small>Recibe tu pedido donde estés</small></div>
            </div></div>
            <div class="col"><div class="beneficio">
                <span class="beneficio-icono"><?= icono('escudo', 22) ?></span>
                <div><b>Compra segura</b><small>Tus datos siempre protegidos</small></div>
            </div></div>
            <div class="col"><div class="beneficio">
                <span class="beneficio-icono"><?= icono('usuario', 22) ?></span>
                <div><b>Seguimiento de pedidos</b><small>Mira su estado en tu cuenta</small></div>
            </div></div>
            <div class="col"><div class="beneficio">
                <span class="beneficio-icono"><?= icono('tarjeta', 22) ?></span>
                <div><b>Comprobante en PDF</b><small>Descárgalo cuando te lo entreguen</small></div>
            </div></div>
        </div>
    </div>

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso mt-4" role="alert">
            <?= e($aviso[1]) ?>
        </div>
    <?php endif; ?>

    <!-- Categorías -->
    <div class="seccion-cab">
        <div>
            <h2 class="titulo-seccion">Explora la tienda</h2>
            <p class="seccion-sub">Encuentra lo que más te gusta del mundo anime</p>
        </div>
    </div>
    <div class="row row-cols-2 row-cols-lg-4 g-3">
        <div class="col"><a href="<?= enlace('mangas') ?>" class="tile-cat">
            <img src="mangas/mang5.jpg" alt="Mangas" loading="lazy">
            <div class="tile-info"><b>Mangas</b><span>Tomos y colecciones</span></div>
        </a></div>
        <div class="col"><a href="<?= enlace('figuras') ?>" class="tile-cat">
            <img src="figuras/fig6.jpg" alt="Figuras" loading="lazy">
            <div class="tile-info"><b>Figuras</b><span>Edición de colección</span></div>
        </a></div>
        <div class="col"><a href="<?= enlace('productos') ?>" class="tile-cat">
            <img src="productos/produ4.jpg" alt="Productos" loading="lazy">
            <div class="tile-info"><b>Productos</b><span>Llaveros, peluches y más</span></div>
        </a></div>
        <div class="col"><a href="<?= enlace('novedades') ?>" class="tile-cat">
            <img src="imagenes/consola_ps4.jpg" alt="Novedades" loading="lazy">
            <div class="tile-info"><b>Novedades</b><span>Consolas y reservas</span></div>
        </a></div>
    </div>

    <!-- Ofertas (productos reales con descuento vigente) -->
    <?php if (!empty($ofertas)): ?>
    <section id="ofertas" class="bloque-ofertas">
        <div class="seccion-cab">
            <div>
                <h2 class="titulo-seccion">⭐ Descuentos por tiempo limitado</h2>
                <p class="seccion-sub">Precios especiales en productos seleccionados</p>
            </div>
            <a href="<?= enlace('figuras') ?>" class="ver-todo">Ver figuras &rarr;</a>
        </div>
        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            <?php foreach ($ofertas as $o): ?>
                <?php $desc = descuentoVigente($o); ?>
                <div class="col">
                    <article class="card producto h-100">
                        <a href="<?= enlace($o['ruta'], ['buscar' => $o['titulo']]) ?>" class="text-decoration-none">
                            <div class="producto-imagen <?= $o['tipo'] === 'manga' ? '' : 'figura' ?>">
                                <img src="<?= e($o['imagen']) ?>" alt="<?= e($o['titulo']) ?>" loading="lazy">
                                <span class="oferta">-<?= $desc ?>%</span>
                            </div>
                        </a>
                        <div class="producto-cuerpo">
                            <h3 class="producto-titulo"><?= e($o['titulo']) ?></h3>
                            <div class="producto-precio">
                                <small>Bs</small> <?= number_format(precioFinal($o), 2) ?>
                                <span class="precio-antes">Bs <?= number_format($o['precio'], 2) ?></span>
                            </div>
                            <?php if (!empty($o['descuento_hasta'])): ?>
                                <small class="text-muted d-block mb-2">Hasta el <?= e(date('d/m/Y', strtotime($o['descuento_hasta']))) ?></small>
                            <?php endif; ?>
                            <div class="mt-auto">
                                <a href="<?= enlace($o['ruta'], ['buscar' => $o['titulo']]) ?>" class="btn btn-aoi-outline w-100">Ver producto</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Novedades reales de cada categoría -->
    <?php foreach ($secciones as $sec): ?>
        <?php if (empty($sec['items'])) { continue; } ?>
        <div class="seccion-cab">
            <div>
                <h2 class="titulo-seccion"><?= e($sec['titulo']) ?></h2>
                <p class="seccion-sub"><?= e($sec['sub']) ?></p>
            </div>
            <a href="<?= enlace($sec['ruta']) ?>" class="ver-todo">Ver todo &rarr;</a>
        </div>
        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            <?php foreach ($sec['items'] as $item): ?>
                <?php $stock = (int)$item['stock']; ?>
                <div class="col">
                    <article class="card producto h-100">
                        <a href="<?= enlace($sec['ruta'], ['buscar' => $item['titulo']]) ?>" class="text-decoration-none">
                            <div class="producto-imagen <?= $sec['clase'] ?>">
                                <img src="<?= e($item['imagen']) ?>" alt="<?= e($item['titulo']) ?>" loading="lazy">
                                <span class="producto-badge"><?= e($item['detalle']) ?></span>
                                <?php if (descuentoVigente($item) > 0): ?><span class="oferta">-<?= descuentoVigente($item) ?>%</span><?php endif; ?>
                            </div>
                        </a>
                        <div class="producto-cuerpo">
                            <h3 class="producto-titulo"><?= e($item['titulo']) ?></h3>
                            <div class="producto-precio"><small>Bs</small> <?= number_format(precioFinal($item), 2) ?><?php if (descuentoVigente($item) > 0): ?> <span class="precio-antes">Bs <?= number_format($item['precio'], 2) ?></span><?php endif; ?></div>
                            <div class="mb-2">
                                <?php if ($stock <= 0): ?>
                                    <span class="badge text-bg-danger">Agotado</span>
                                <?php elseif ($stock <= 3): ?>
                                    <span class="badge text-bg-warning">¡Últimas <?= $stock ?> <?= $stock === 1 ? 'unidad' : 'unidades' ?>!</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">Disponible</span>
                                <?php endif; ?>
                            </div>
                            <div class="mt-auto">
                                <a href="<?= enlace($sec['ruta'], ['buscar' => $item['titulo']]) ?>" class="btn btn-aoi w-100">Ver producto</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <!-- Llamado a la acción -->
    <?php if (!esAdmin()): ?>
        <section class="banner-cta">
            <?php if (estaLogueado()): ?>
                <h2>¿Cómo va tu pedido?</h2>
                <p>Revisa el estado de tus compras y descarga tu comprobante cuando te las entreguen.</p>
                <a href="<?= enlace('mis-pedidos') ?>" class="btn btn-blanco">Ver mis pedidos</a>
            <?php else: ?>
                <h2>Crea tu cuenta y compra con seguimiento</h2>
                <p>Regístrate gratis para comprar, ver el estado de tus pedidos y descargar tus comprobantes.</p>
                <a href="<?= enlace('registro') ?>" class="btn btn-blanco">Crear cuenta</a>
                <a href="<?= enlace('login') ?>" class="btn btn-claro ms-1">Iniciar sesión</a>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<!-- Ventana "¿De qué trata la página?" -->
<div class="modal fade" id="modalInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bienvenidos a AoiParadise</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                Somos el paraíso definitivo para los amantes del anime, el manga y la cultura geek.
                Aquí encontrarás las últimas novedades en tomos de tus mangas favoritos, figuras coleccionables
                de la más alta calidad y una increíble variedad de productos exclusivos.
                ¡Explora nuestro catálogo y vive la experiencia completa!
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-aoi" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

