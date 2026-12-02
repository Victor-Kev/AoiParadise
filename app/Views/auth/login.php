<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">

            <div class="text-center mb-4">
                <a class="marca marca-grande" href="<?= enlace('inicio') ?>">Aoi<b>Paradise</b></a>
                <p class="footer-texto mt-2 mb-0">Inicia sesión para continuar</p>
            </div>

            <?php if ($avisoCompra): ?>
                <div class="alert alert-info text-center">Para comprar necesitas iniciar sesión o crear tu cuenta de cliente.</div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger text-center">Usuario o contraseña incorrectos</div>
            <?php endif; ?>

            <form method="POST" action="<?= enlace('login/procesar') ?>" class="card card-body form-aoi p-4">
                <input type="hidden" name="volver" value="<?= e($volver) ?>">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="nombre_usuario" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="contrasena" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-aoi w-100">Entrar</button>
            </form>

            <p class="text-center mt-3 footer-texto">
                ¿No tienes cuenta? <a href="<?= enlace('registro', ['volver' => $volver]) ?>" class="contacto">Regístrate aquí</a>
            </p>
        </div>
    </div>
</main>

