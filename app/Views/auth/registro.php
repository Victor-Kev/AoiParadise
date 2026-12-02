<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">

            <div class="text-center mb-4">
                <a class="marca marca-grande" href="<?= enlace('inicio') ?>">Aoi<b>Paradise</b></a>
                <p class="footer-texto mt-2 mb-0">Crea tu cuenta de cliente</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger text-center">Ese nombre de usuario ya existe o los datos no son válidos</div>
            <?php endif; ?>

            <form method="POST" action="<?= enlace('registro/guardar') ?>" class="card card-body form-aoi p-4">
                <input type="hidden" name="volver" value="<?= e($volver) ?>">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="nombre_usuario" maxlength="50" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña (mínimo 6 caracteres)</label>
                    <input type="password" name="contrasena" minlength="6" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-aoi w-100">Registrarme</button>
            </form>

            <p class="text-center mt-3 footer-texto">
                ¿Ya tienes cuenta? <a href="<?= enlace('login', ['volver' => $volver]) ?>" class="contacto">Inicia sesión</a>
            </p>
        </div>
    </div>
</main>

