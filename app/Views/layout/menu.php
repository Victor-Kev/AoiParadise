<?php
use App\Core\Auth;

// Barra de navegación fija. Variables: $paginaActual y $menu (carrito, pendientes, stockBajo)
?>
<nav class="navbar navbar-expand-lg navbar-aoi sticky-top">
    <div class="container-xl">
        <a class="marca" href="<?= enlace('inicio') ?>">Aoi<b>Paradise</b></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
                aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav mx-lg-auto">
                <li class="nav-item"><a href="<?= enlace('inicio') ?>" class="nav-link <?= $paginaActual === 'inicio' ? 'activo' : '' ?>">Inicio</a></li>
                <li class="nav-item"><a href="<?= enlace('mangas') ?>" class="nav-link <?= $paginaActual === 'mangas' ? 'activo' : '' ?>">Mangas</a></li>
                <li class="nav-item"><a href="<?= enlace('figuras') ?>" class="nav-link <?= $paginaActual === 'figuras' ? 'activo' : '' ?>">Figuras</a></li>
                <li class="nav-item"><a href="<?= enlace('productos') ?>" class="nav-link <?= $paginaActual === 'productos' ? 'activo' : '' ?>">Productos</a></li>
                <li class="nav-item"><a href="<?= enlace('novedades') ?>" class="nav-link <?= $paginaActual === 'novedades' ? 'activo' : '' ?>">Novedades</a></li>
                <?php if (Auth::logueado() && !Auth::esAdmin()): ?>
                    <li class="nav-item"><a href="<?= enlace('mis-pedidos') ?>" class="nav-link <?= $paginaActual === 'mis_pedidos' ? 'activo' : '' ?>">Mis pedidos</a></li>
                <?php endif; ?>
                <?php if (Auth::esAdmin()): ?>
                    <!-- Solo administrador: usuarios y listados en tablas -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($paginaActual, ['usuarios', 'listados', 'listado_productos', 'listado_pedidos', 'listado_compras', 'ver_pedido', 'reportes', 'stock_bajo']) ? 'seccion-activa' : '' ?>"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Administración<?php if ($menu['pendientes'] > 0): ?><span class="insignia-pendientes" title="Pedidos pendientes"><?= (int)$menu['pendientes'] ?></span><?php endif; ?><?php if ($menu['stockBajo'] > 0): ?><span class="insignia-pendientes bg-warning text-dark" title="Productos con stock bajo"><?= (int)$menu['stockBajo'] ?></span><?php endif; ?></a>
                        <ul class="dropdown-menu dropdown-menu-aoi">
                            <li><a class="dropdown-item" href="<?= enlace('usuarios') ?>">Usuarios</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= enlace('admin/productos') ?>">Listado de productos</a></li>
                            <li><a class="dropdown-item" href="<?= enlace('admin/stock') ?>">Stock bajo<?php if ($menu['stockBajo'] > 0): ?><span class="insignia-pendientes bg-warning text-dark"><?= (int)$menu['stockBajo'] ?></span><?php endif; ?></a></li>
                            <li><a class="dropdown-item" href="<?= enlace('admin/pedidos') ?>">Listado de pedidos<?php if ($menu['pendientes'] > 0): ?><span class="insignia-pendientes"><?= (int)$menu['pendientes'] ?></span><?php endif; ?></a></li>
                            <li><a class="dropdown-item" href="<?= enlace('admin/compras') ?>">Listado de compras</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= enlace('admin/reportes') ?>">Reportes en PDF</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center flex-wrap gap-2 mt-3 mt-lg-0">
                <?php if (!Auth::esAdmin()): ?>
                    <!-- El carrito solo existe para clientes: el admin no compra -->
                    <a href="<?= enlace('carrito') ?>" class="carrito-nav" title="Ver carrito">
                        <?= icono('carrito', 20) ?>
                        <span class="carrito-cuenta"><?= (int)$menu['carrito'] ?></span>
                    </a>
                <?php endif; ?>

                <?php if (Auth::logueado()): ?>
                    <span class="usuario-chip">
                        <?= icono('usuario', 16) ?>
                        <?= e(Auth::nombre()) ?>
                        <span class="rol <?= Auth::esAdmin() ? 'rol-admin' : 'rol-cliente' ?>"><?= Auth::esAdmin() ? 'Admin' : 'Cliente' ?></span>
                    </span>
                    <a href="<?= enlace('logout') ?>" class="btn btn-sm btn-aoi-outline"><?= icono('salir', 16) ?> Salir</a>
                <?php else: ?>
                    <a href="<?= enlace('login') ?>" class="btn btn-sm btn-aoi">Iniciar sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
