<?php
require_once __DIR__ . '/includes/auth.php'; require_login(); require_once __DIR__ . '/config/database.php';
$page_title = 'Panel principal';
$users = (int) db()->query('SELECT COUNT(*) FROM usuarios WHERE estado = 1')->fetchColumn();
$patients = (int) db()->query('SELECT COUNT(*) FROM pacientes WHERE estado = 1')->fetchColumn();
$medications = (int) db()->query('SELECT COUNT(*) FROM medicamentos WHERE estado = 1')->fetchColumn();
$lowStock = (int) db()->query('SELECT COUNT(*) FROM medicamentos WHERE estado = 1 AND stock <= stock_minimo')->fetchColumn();
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/sidebar.php';
?>
<main class="content"><header class="page-header"><div><p class="eyebrow">Bienvenido/a</p><h1><?= e($_SESSION['user']['nombre']) ?></h1></div></header><?php display_flash(); ?>
<section class="stats"><article class="stat"><span>Usuarios activos</span><strong><?= $users ?></strong></article><article class="stat"><span>Pacientes activos</span><strong><?= $patients ?></strong><a href="<?= e(url('pacientes/listar.php')) ?>">Ver pacientes</a></article><article class="stat"><span>Medicamentos activos</span><strong><?= $medications ?></strong><a href="<?= e(url('medicamentos/listar.php')) ?>"><?= $lowStock ? $lowStock . ' con stock bajo' : 'Ver medicamentos' ?></a></article></section>
<section class="card"><h2>Estado del sistema</h2><p>La autenticación, los usuarios, los pacientes y los medicamentos están activos. Los módulos de tratamientos e inventario se incorporarán después.</p></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
