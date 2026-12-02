<?php parcial('hero', $hero); ?>

<main class="container-xl py-4">

    <?php if ($aviso): ?>
        <div class="alert alert-<?= $aviso[0] ?> text-center mx-auto aviso" role="alert"><?= e($aviso[1]) ?></div>
    <?php endif; ?>

    <div class="barra-herramientas">
        <form method="GET" action="index.php" class="buscador-pro">
            <?= campoRuta('usuarios') ?>
            <span class="buscador-icono"><?= icono('buscar', 18) ?></span>
            <input type="text" name="buscar" class="form-control"
                   value="<?= e($busqueda) ?>" placeholder="Buscar por nombre de usuario...">
            <button class="btn btn-aoi" type="submit">Buscar</button>
        </form>

        <div class="barra-derecha">
            <span class="contador"><?= $total ?> <?= $total === 1 ? 'usuario' : 'usuarios' ?></span>
            <button type="button" class="btn btn-aoi" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                <?= icono('mas', 16) ?> Añadir usuario
            </button>
        </div>
    </div>

    <?php if ($total === 0): ?>
        <div class="estado-vacio">
            <?= icono('usuario', 40) ?>
            <p class="mb-0">No se encontraron usuarios para "<?= e($busqueda) ?>"</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-aoi align-middle mb-0">
                <thead>
                    <tr><th>#</th><th>Usuario</th><th>Rol</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <?php $esYo = ((int)$u['id'] === $miId); ?>
                        <tr>
                            <td><?= (int)$u['id'] ?></td>
                            <td>
                                <?= icono('usuario', 16) ?> <?= e($u['nombre_usuario']) ?>
                                <?php if ($esYo): ?><span class="etiqueta-yo">tú</span><?php endif; ?>
                            </td>
                            <td>
                                <span class="rol <?= $u['nivel'] >= 8 ? 'rol-admin' : 'rol-cliente' ?>">
                                    <?= $u['nivel'] >= 8 ? 'Admin' : 'Cliente' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-end">
                                    <!-- U - UPDATE -->
                                    <button type="button" class="btn btn-admin btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalUsuario"
                                            data-id="<?= (int)$u['id'] ?>"
                                            data-usuario="<?= e($u['nombre_usuario']) ?>"
                                            data-nivel="<?= $u['nivel'] >= 8 ? 8 : 6 ?>"
                                            data-propio="<?= $esYo ? '1' : '0' ?>"><?= icono('lapiz', 15) ?> Editar</button>

                                    <!-- D - DELETE (no se puede eliminar la propia cuenta) -->
                                    <form method="POST" action="<?= enlace('usuarios/eliminar') ?>"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar este usuario?')">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <button type="submit" class="btn btn-admin btn-admin-peligro btn-sm"
                                                <?= $esYo ? 'disabled title="No puedes eliminar tu propia cuenta"' : '' ?>><?= icono('papelera', 15) ?> Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<!-- ===== MODAL CREAR / EDITAR USUARIO ===== -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= enlace('usuarios/guardar') ?>" class="modal-content">
            <!-- id vacío = modo CREAR | id con número = modo EDITAR -->
            <input type="hidden" name="id" id="usuarioId">

            <div class="modal-header">
                <h5 class="modal-title" id="usuarioTitulo">Nuevo usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nombre de usuario</label>
                    <input type="text" name="nombre_usuario" id="usuarioNombre" maxlength="50" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="contrasena" id="usuarioClave" minlength="6" class="form-control" autocomplete="new-password">
                    <div class="form-text" id="usuarioClaveAyuda"></div>
                </div>
                <div class="mb-1">
                    <label class="form-label">Rol</label>
                    <select name="nivel" id="usuarioNivel" class="form-select">
                        <option value="6">Cliente (nivel 6)</option>
                        <option value="8">Administrador (nivel 8)</option>
                    </select>
                    <div class="form-text" id="usuarioNivelAyuda"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-aoi-outline" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-aoi" id="usuarioBoton">Guardar usuario</button>
            </div>
        </form>
    </div>
</div>

<script>
// e.relatedTarget es el botón que abrió el modal ("Añadir usuario" o "Editar")
document.getElementById('modalUsuario').addEventListener('show.bs.modal', function (e) {
    var b = e.relatedTarget;
    var editando = b.dataset.id !== undefined;       // "Añadir usuario" no tiene data-id => crear
    var propio = editando && b.dataset.propio === '1';

    document.getElementById('usuarioId').value = editando ? b.dataset.id : '';
    document.getElementById('usuarioNombre').value = editando ? b.dataset.usuario : '';
    document.getElementById('usuarioNivel').value = editando ? b.dataset.nivel : '6';

    // Contraseña: obligatoria al crear, opcional al editar
    var clave = document.getElementById('usuarioClave');
    clave.value = '';
    clave.required = !editando;
    document.getElementById('usuarioClaveAyuda').textContent = editando
        ? 'Déjala vacía para conservar la contraseña actual.'
        : 'Mínimo 6 caracteres.';

    // Tu propio rol no se puede cambiar (evita quedarte sin administradores)
    document.getElementById('usuarioNivel').disabled = propio;
    document.getElementById('usuarioNivelAyuda').textContent = propio ? 'No puedes cambiar tu propio rol.' : '';

    document.getElementById('usuarioTitulo').textContent = editando ? 'Editar usuario' : 'Nuevo usuario';
    document.getElementById('usuarioBoton').textContent = editando ? 'Guardar cambios' : 'Guardar usuario';
});
</script>

