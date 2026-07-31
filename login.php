<?php
require_once __DIR__ . '/includes/auth.php';
if (logged_in()) redirect('/dashboard.php');
$page_title = 'Ingresar | MedLog CRM'; require __DIR__ . '/includes/header.php';
?>
<main class="login-page"><section class="login-card"><h1>Fe y Esperanza</h1><p>Gestión de logística médica</p><?php display_flash(); ?>
<form method="post" action="<?= e(url('autenticar.php')) ?>" class="form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Usuario<input name="usuario" autocomplete="username" required autofocus maxlength="50"></label>
<label>Contraseña<input name="password" type="password" autocomplete="current-password" required></label>
<button type="submit">Ingresar</button></form></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
