<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="estado-vacio">
            <?= icono('carrito', 44) ?>
            <p class="mb-3">Tu carrito está vacío</p>
            <a href="<?= enlace('mangas') ?>" class="btn btn-aoi">Ver mangas</a>
            <a href="<?= enlace('figuras') ?>" class="btn btn-aoi-outline">Ver figuras</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Lista de productos -->
            <div class="col-lg-8">
                <?php foreach ($items as $it): ?>
                    <div class="item-carrito">
                        <img src="<?= e($it['imagen']) ?>" alt="<?= e($it['titulo']) ?>">

                        <div>
                            <span class="item-tipo"><?= $etiquetasTipo[$it['tipo']] ?></span>
                            <div class="item-titulo"><?= e($it['titulo']) ?></div>
                            <div class="item-unit">Bs <?= number_format($it['precio'], 2) ?> c/u</div>
                            <?php if ($it['stock'] <= 0): ?>
                                <span class="badge text-bg-danger">Agotado: quítalo del carrito</span>
                            <?php elseif ($it['cantidad'] > $it['stock']): ?>
                                <span class="badge text-bg-danger">Solo quedan <?= (int)$it['stock'] ?>: reduce la cantidad</span>
                            <?php elseif ($it['stock'] <= $stockBajo): ?>
                                <span class="badge text-bg-warning">Solo quedan <?= (int)$it['stock'] ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Cantidad: − y + -->
                        <div class="item-cantidad">
                            <form method="POST" action="<?= enlace('carrito/accion') ?>">
                                <input type="hidden" name="accion" value="menos">
                                <input type="hidden" name="clave" value="<?= e($it['clave']) ?>">
                                <button type="submit" class="btn-cant" aria-label="Quitar una unidad" <?= $it['cantidad'] <= 1 ? 'disabled' : '' ?>>−</button>
                            </form>
                            <span class="cant-numero"><?= (int)$it['cantidad'] ?></span>
                            <form method="POST" action="<?= enlace('carrito/accion') ?>">
                                <input type="hidden" name="accion" value="mas">
                                <input type="hidden" name="clave" value="<?= e($it['clave']) ?>">
                                <button type="submit" class="btn-cant" aria-label="Agregar una unidad" <?= ($it['cantidad'] >= $maxUnidades || $it['cantidad'] >= $it['stock']) ? 'disabled' : '' ?>>+</button>
                            </form>
                        </div>

                        <div class="item-subtotal">Bs <?= number_format($it['subtotal'], 2) ?></div>

                        <form method="POST" action="<?= enlace('carrito/accion') ?>">
                            <input type="hidden" name="accion" value="quitar">
                            <input type="hidden" name="clave" value="<?= e($it['clave']) ?>">
                            <button type="submit" class="btn btn-admin btn-admin-peligro btn-sm" title="Quitar del carrito" aria-label="Quitar del carrito"><?= icono('papelera', 16) ?></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Resumen y total -->
            <div class="col-lg-4">
                <div class="resumen-carrito">
                    <h2>Resumen</h2>
                    <div class="fila-resumen"><span>Productos distintos</span><span><?= count($items) ?></span></div>
                    <div class="fila-resumen"><span>Unidades</span><span><?= (int)$unidades ?></span></div>
                    <div class="fila-resumen total"><span>Total a pagar</span><span>Bs <?= number_format($total, 2) ?></span></div>

                    <?php if (!estaLogueado()): ?>
                        <!-- Visitante: debe iniciar sesión o registrarse para comprar (el carrito se conserva) -->
                        <a href="<?= enlace('login', ['volver' => 'carrito', 'msg' => 'login_compra']) ?>" class="btn btn-aoi w-100 mt-3 <?= $hayProblemaStock ? 'disabled' : '' ?>">Iniciar sesión para comprar</a>
                    <?php else: ?>
                    <button type="button" class="btn btn-aoi w-100 mt-3" data-bs-toggle="modal" data-bs-target="#modalCheckout"
                            <?= $hayProblemaStock ? 'disabled' : '' ?>>
                        Finalizar compra
                    </button>
                    <?php endif; ?>
                    <?php if ($hayProblemaStock): ?>
                        <div class="form-text text-danger text-center">Ajusta los productos sin stock suficiente para continuar.</div>
                    <?php endif; ?>
                    <a href="<?= enlace('mangas') ?>" class="btn btn-aoi-outline w-100 mt-2">Seguir comprando</a>

                    <form method="POST" action="<?= enlace('carrito/accion') ?>" class="mt-2"
                          onsubmit="return confirm('¿Vaciar todo el carrito?')">
                        <input type="hidden" name="accion" value="vaciar">
                        <button type="submit" class="btn btn-admin btn-admin-peligro w-100">Vaciar carrito</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php if (!empty($items) && estaLogueado()): ?>
<!-- Modal: datos de envío y pago para finalizar la compra -->
<div class="modal fade" id="modalCheckout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= enlace('carrito/comprar') ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= icono('tarjeta', 20) ?> Finalizar compra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <div class="resumen-compra justify-content-between">
                    <div class="resumen-titulo"><?= (int)$unidades ?> <?= $unidades === 1 ? 'unidad' : 'unidades' ?> en total</div>
                    <div class="resumen-precio">Bs <?= number_format($total, 2) ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre del titular</label>
                    <input type="text" name="nombre_titular" maxlength="150" class="form-control" required>
                </div>

                <!-- Estos 3 campos son SOLO visuales: no tienen "name", no se envían ni se guardan -->
                <div class="mb-3">
                    <label class="form-label">Número de tarjeta</label>
                    <input type="text" maxlength="16" class="form-control" placeholder="1234 5678 9012 3456">
                </div>
                <div class="row mb-3">
                    <div class="col-7">
                        <label class="form-label">Vencimiento</label>
                        <input type="month" class="form-control">
                    </div>
                    <div class="col-5">
                        <label class="form-label">CVV</label>
                        <input type="password" maxlength="3" class="form-control" placeholder="123">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dirección de envío</label>
                    <input type="text" name="direccion" maxlength="200" class="form-control" required>
                </div>
                <div class="mb-1">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" maxlength="100" class="form-control" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-aoi-outline" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-aoi">Confirmar compra</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

