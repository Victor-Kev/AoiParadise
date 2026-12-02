<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if (!$dompdfInstalado): ?>
        <div class="alert alert-warning mx-auto aviso" role="alert">
            Falta la librería <b>Dompdf</b>. Instálala con Composer (<code>composer install</code>) o cópiala en <code>libs/dompdf</code>.
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Reporte de ventas por intervalo de fechas -->
        <div class="col-lg-6">
            <form method="GET" action="index.php" target="_blank" class="card card-body form-aoi p-4 card-reporte">
                <?= campoRuta('admin/reportes/ventas') ?>
                <h2>Reporte de ventas</h2>
                <p>Resumen, ventas por día y detalle de cada compra en el periodo que elijas.</p>

                <div class="rangos-rapidos">
                    <button type="button" class="btn btn-admin" data-rango="hoy">Hoy</button>
                    <button type="button" class="btn btn-admin" data-rango="semana">Últimos 7 días</button>
                    <button type="button" class="btn btn-admin" data-rango="mes">Este mes</button>
                    <button type="button" class="btn btn-admin" data-rango="mespasado">Mes pasado</button>
                    <button type="button" class="btn btn-admin" data-rango="anio">Este año</button>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Desde</label>
                        <input type="date" name="desde" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Hasta</label>
                        <input type="date" name="hasta" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Cliente o producto (opcional)</label>
                    <input type="text" name="buscar" class="form-control" placeholder="Ej: Bleach, o el nombre de un cliente">
                </div>
                <div class="mb-3">
                    <label class="form-label">Pedidos incluidos</label>
                    <select name="estado" class="form-select">
                        <option value="confirmados">Solo confirmados (aprobados y entregados)</option>
                        <option value="todos">Todos los pedidos</option>
                        <option value="Pendiente">Solo pendientes</option>
                        <option value="Aprobado">Solo aprobados</option>
                        <option value="Rechazado">Solo rechazados</option>
                        <option value="Entregado">Solo entregados</option>
                    </select>
                </div>
                <p class="form-text mb-3">Si dejas las fechas vacías, se incluye todo el historial.</p>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-aoi flex-grow-1">Ver PDF</button>
                    <button type="submit" name="descargar" value="1" class="btn btn-aoi-outline flex-grow-1">Descargar</button>
                </div>
            </form>
        </div>

        <div class="col-lg-6 d-flex flex-column gap-4">

            <!-- Productos más vendidos -->
            <form method="GET" action="index.php" target="_blank" class="card card-body form-aoi p-4 card-reporte">
                <?= campoRuta('admin/reportes/mas-vendidos') ?>
                <h2>Productos más vendidos</h2>
                <p>Ranking de los 20 productos con más unidades vendidas, con gráfico de barras.</p>

                <div class="rangos-rapidos">
                    <button type="button" class="btn btn-admin" data-rango="mes">Este mes</button>
                    <button type="button" class="btn btn-admin" data-rango="mespasado">Mes pasado</button>
                    <button type="button" class="btn btn-admin" data-rango="anio">Este año</button>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Desde</label>
                        <input type="date" name="desde" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Hasta</label>
                        <input type="date" name="hasta" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pedidos incluidos</label>
                    <select name="estado" class="form-select">
                        <option value="confirmados">Solo confirmados (aprobados y entregados)</option>
                        <option value="todos">Todos los pedidos</option>
                        <option value="Pendiente">Solo pendientes</option>
                        <option value="Aprobado">Solo aprobados</option>
                        <option value="Rechazado">Solo rechazados</option>
                        <option value="Entregado">Solo entregados</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-aoi flex-grow-1">Ver PDF</button>
                    <button type="submit" name="descargar" value="1" class="btn btn-aoi-outline flex-grow-1">Descargar</button>
                </div>
            </form>

            <!-- Catálogo -->
            <form method="GET" action="index.php" target="_blank" class="card card-body form-aoi p-4 card-reporte">
                <?= campoRuta('admin/reportes/catalogo') ?>
                <h2>Catálogo de productos</h2>
                <p>Lista de precios de la tienda, completa o por tipo de producto.</p>

                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos</option>
                        <option value="Manga">Mangas</option>
                        <option value="Figura">Figuras</option>
                        <option value="Producto">Productos</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-aoi flex-grow-1">Ver PDF</button>
                    <button type="submit" name="descargar" value="1" class="btn btn-aoi-outline flex-grow-1">Descargar</button>
                </div>
            </form>
        </div>
    </div>

    <p class="text-center footer-texto mt-4">
        El comprobante de un pedido se genera desde <a href="<?= enlace('admin/pedidos') ?>" class="contacto">Listado de pedidos</a> &rarr; Ver detalle.
    </p>
</main>

<script>
// Botones de rango rápido: rellenan "Desde" y "Hasta" del formulario donde están
function dosDigitos(n) { return (n < 10 ? '0' : '') + n; }
function aISO(d) { return d.getFullYear() + '-' + dosDigitos(d.getMonth() + 1) + '-' + dosDigitos(d.getDate()); }

document.querySelectorAll('[data-rango]').forEach(function (boton) {
    boton.addEventListener('click', function () {
        var form = boton.closest('form');
        var hoy = new Date();
        var d1, d2;

        if (boton.dataset.rango === 'hoy')            { d1 = hoy; d2 = hoy; }
        else if (boton.dataset.rango === 'semana')    { d2 = hoy; d1 = new Date(hoy); d1.setDate(hoy.getDate() - 6); }
        else if (boton.dataset.rango === 'mes')       { d1 = new Date(hoy.getFullYear(), hoy.getMonth(), 1); d2 = hoy; }
        else if (boton.dataset.rango === 'mespasado') { d1 = new Date(hoy.getFullYear(), hoy.getMonth() - 1, 1); d2 = new Date(hoy.getFullYear(), hoy.getMonth(), 0); }
        else                                          { d1 = new Date(hoy.getFullYear(), 0, 1); d2 = hoy; }

        form.elements['desde'].value = aISO(d1);
        form.elements['hasta'].value = aISO(d2);
    });
});
</script>

