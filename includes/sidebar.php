<aside class="sidebar">
  <a class="brand" href="<?= e(url('dashboard.php')) ?>">Fe y Esperanza</a>
  <nav>
    <a href="<?= e(url('dashboard.php')) ?>">Panel principal</a>
    <a href="<?= e(url('pacientes/listar.php')) ?>">Pacientes</a>
    <a href="<?= e(url('medicamentos/listar.php')) ?>">Medicamentos</a>
    <a href="<?= e(url('inventario/listar.php')) ?>">Inventario</a>
    <?php if (($_SESSION['user']['rol'] ?? '') === 'Administrador'): ?><a href="<?= e(url('usuarios/listar.php')) ?>">Usuarios</a><?php endif; ?>
  </nav>
  <div class="sidebar-user"><strong><?= e($_SESSION['user']['nombre'] ?? '') ?></strong><span><?= e($_SESSION['user']['rol'] ?? '') ?></span><a href="<?= e(url('logout.php')) ?>">Cerrar sesión</a></div>
</aside>
