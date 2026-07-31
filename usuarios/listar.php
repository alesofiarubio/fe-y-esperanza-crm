<?php
require_once __DIR__ . '/../includes/auth.php'; require_role('Administrador'); require_once __DIR__ . '/../config/database.php';
$page_title = 'Usuarios'; $users = db()->query('SELECT id, nombre, usuario, rol, estado, fecha_registro FROM usuarios ORDER BY nombre')->fetchAll();
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><header class="page-header"><h1>Usuarios</h1><a class="button" href="<?= e(url('usuarios/nuevo.php')) ?>">Nuevo usuario</a></header><?php display_flash(); ?>
<section class="card table-wrap"><table><thead><tr><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Estado</th><th></th></tr></thead><tbody><?php foreach ($users as $u): ?><tr><td><?= e($u['nombre']) ?></td><td><?= e($u['usuario']) ?></td><td><?= e($u['rol']) ?></td><td><span class="badge <?= $u['estado'] ? 'active' : 'inactive' ?>"><?= $u['estado'] ? 'Activo' : 'Inactivo' ?></span></td><td><?php if ($u['id'] != $_SESSION['user']['id']): ?><form method="post" action="<?= e(url('usuarios/cambiar_estado.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="link-button" type="submit"><?= $u['estado'] ? 'Desactivar' : 'Activar' ?></button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
