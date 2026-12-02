<!-- ===== Portada ===== -->
<section class="nov-portada">
    <div class="container-xl">
        <span class="nov-etiqueta">Próximamente</span>
        <h1 class="nov-titulo">Llegan los <span>juegos</span></h1>
        <p class="nov-texto">Clásicos de PlayStation que vuelven a la tienda. Reserva los tuyos antes de que se agoten.</p>
        <div class="nov-botones">
            <a href="#reserva" class="btn btn-aoi">Reservar ahora</a>
            <a href="#consolas" class="btn btn-claro">Ver consolas</a>
        </div>
    </div>
</section>

<main class="container-xl pb-4">

    <!-- Cómo reservar -->
    <div class="pasos">
        <div class="row row-cols-1 row-cols-md-3 g-2">
            <div class="col"><div class="paso"><span class="paso-num">1</span><div><b>Elige tu consola</b><small>Mira los juegos que llegan</small></div></div></div>
            <div class="col"><div class="paso"><span class="paso-num">2</span><div><b>Envía tu reserva</b><small>Completa el formulario o escríbenos</small></div></div></div>
            <div class="col"><div class="paso"><span class="paso-num">3</span><div><b>Te contactamos</b><small>Te avisamos cuando estén listos</small></div></div></div>
        </div>
    </div>

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso mt-4" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <!-- Consolas -->
    <div class="nov-cab" id="consolas">
        <h2 class="titulo-seccion">Consolas y juegos</h2>
        <p class="nov-sub">Elige una y te llevamos directo a la reserva</p>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($consolas as $c): ?>
            <div class="col">
                <article class="consola-card">
                    <div class="consola-img">
                        <img src="<?= $c[0] ?>" alt="<?= e($c[1]) ?>" loading="lazy">
                        <span class="consola-badge">Próximamente</span>
                    </div>
                    <div class="consola-cuerpo">
                        <h3 class="consola-nombre"><?= e($c[1]) ?></h3>
                        <p class="consola-desc"><?= e($c[2]) ?></p>
                        <div class="chips-juegos">
                            <?php foreach ($c[3] as $juego): ?>
                                <span class="chip-juego"><?= e($juego) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a href="#reserva" class="btn btn-aoi mt-auto" data-consola="<?= e($c[1]) ?>">Reservar juegos de <?= e($c[1]) ?></a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Reserva (C - CREATE en la tabla reservas) -->
    <div class="row g-4 mt-4" id="reserva">
        <div class="col-lg-5">
            <div class="reserva-info">
                <h2>Reserva tus juegos</h2>
                <p>Déjanos tus datos y qué juego buscas. Te contactaremos apenas llegue a la tienda.</p>
                <ul>
                    <li>Sin pagar por adelantado</li>
                    <li>Te avisamos por correo o teléfono</li>
                    <li>También puedes escribirnos por WhatsApp</li>
                </ul>
                <a href="#" id="btnWhatsapp" target="_blank" rel="noopener" class="btn btn-blanco">Enviar por WhatsApp</a>
            </div>
        </div>

        <div class="col-lg-7">
            <form method="POST" action="<?= enlace('novedades/reservar') ?>" class="card card-body form-aoi form-reserva p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" id="rNombre" maxlength="100" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" id="rTelefono" maxlength="30" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" id="rCorreo" maxlength="120" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Mensaje</label>
                        <textarea name="mensaje" id="rMensaje" rows="4" maxlength="500" class="form-control" placeholder="¿Qué juegos o consola te interesan?" required></textarea>
                    </div>
                </div>

                <!-- Vista previa en vivo de lo que se escribe en el formulario -->
                <div class="vista-reserva mt-3">
                    <strong>Vista previa</strong>
                    <p class="mb-0"><b>Nombre:</b> <span id="pNombre"></span></p>
                    <p class="mb-0"><b>Correo:</b> <span id="pCorreo"></span></p>
                    <p class="mb-0"><b>Teléfono:</b> <span id="pTelefono"></span></p>
                    <p class="mb-0"><b>Mensaje:</b> <span id="pMensaje"></span></p>
                </div>

                <button type="submit" class="btn btn-aoi w-100 py-2">Reservar</button>
            </form>
        </div>
    </div>

    <?php if (esAdmin()): ?>
        <!-- SOLO administrador: reservas recibidas (R - READ y D - DELETE) -->
        <h2 class="titulo-seccion text-center mt-5">Reservas recibidas</h2>
        <div class="table-responsive">
            <table class="table table-aoi align-middle mb-0">
                <thead>
                    <tr><th>#</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Mensaje</th><th>Fecha</th><th></th></tr>
                </thead>
                <tbody>
                    <?php if (count($reservas) === 0): ?>
                        <tr><td colspan="7" class="text-center sin-resultados py-4">Todavía no hay reservas</td></tr>
                    <?php endif; ?>
                    <?php foreach ($reservas as $r): ?>
                        <tr>
                            <td><?= (int)$r['id'] ?></td>
                            <td><?= e($r['nombre']) ?></td>
                            <td><?= e($r['correo']) ?></td>
                            <td><?= e($r['telefono']) ?></td>
                            <td><?= e($r['mensaje']) ?></td>
                            <td><?= e($r['fecha']) ?></td>
                            <td>
                                <form method="POST" action="<?= enlace('novedades/eliminar-reserva') ?>"
                                      onsubmit="return confirm('¿Eliminar esta reserva?')">
                                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <button type="submit" class="btn btn-admin btn-admin-peligro btn-sm"><?= icono('papelera', 15) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<script>
// Vista previa en vivo + enlace de WhatsApp
var campos = {nombre: 'rNombre', correo: 'rCorreo', telefono: 'rTelefono', mensaje: 'rMensaje'};
var vistas = {nombre: 'pNombre', correo: 'pCorreo', telefono: 'pTelefono', mensaje: 'pMensaje'};

function actualizar() {
    var datos = {};
    for (var k in campos) {
        datos[k] = document.getElementById(campos[k]).value;
        document.getElementById(vistas[k]).textContent = datos[k];
    }
    var texto = '*SOLICITUD DE RESERVA*\n\nNombre: ' + datos.nombre + '\nCorreo: ' + datos.correo +
                '\nTeléfono: ' + datos.telefono + '\nMensaje: ' + datos.mensaje;
    document.getElementById('btnWhatsapp').href = 'https://wa.me/' + <?= json_encode($whatsapp) ?> + '?text=' + encodeURIComponent(texto);
}
for (var k in campos) { document.getElementById(campos[k]).addEventListener('input', actualizar); }
actualizar();

// Al tocar "Reservar juegos de ..." se precarga el mensaje (solo si todavía está vacío)
document.querySelectorAll('[data-consola]').forEach(function (b) {
    b.addEventListener('click', function () {
        var m = document.getElementById('rMensaje');
        if (m.value.trim() === '') {
            m.value = 'Quiero reservar juegos de ' + b.dataset.consola + '.';
            actualizar();
        }
    });
});
</script>

