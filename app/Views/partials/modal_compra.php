<?php
// Modal de compra compartido por mangas, figuras y productos. Variable: $tipo ('manga' | 'figura' | 'producto')
// Solo se incluye para clientes: el administrador no compra.
?>
<div class="modal fade" id="modalCompra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= enlace('pedido/comprar') ?>" class="modal-content">
            <input type="hidden" name="id" id="compraId">
            <input type="hidden" name="tipo" value="<?= e($tipo) ?>">

            <div class="modal-header">
                <h5 class="modal-title"><?= icono('tarjeta', 20) ?> Finalizar compra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <!-- Resumen del producto -->
                <div class="resumen-compra">
                    <img id="compraImagen" src="" alt="">
                    <div>
                        <div class="resumen-titulo" id="compraTitulo"></div>
                        <div class="resumen-precio">Bs <span id="compraPrecio"></span></div>
                    </div>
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

<script>
// Al abrir el modal, e.relatedTarget es el botón "Comprar" que se tocó:
// de él leemos los data-... para rellenar el modal
document.getElementById('modalCompra').addEventListener('show.bs.modal', function (e) {
    var b = e.relatedTarget;
    document.getElementById('compraId').value = b.dataset.id;
    document.getElementById('compraTitulo').textContent = b.dataset.titulo;
    document.getElementById('compraPrecio').textContent = b.dataset.precio;
    document.getElementById('compraImagen').src = b.dataset.imagen;
});
</script>
