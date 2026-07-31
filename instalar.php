<?php
require_once __DIR__ . '/config/app.php'; require_once __DIR__ . '/config/database.php';

$hasUsers = (int) db()->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() > 0;
if ($hasUsers) redirect('/login.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $nombre = trim($_POST['nombre'] ?? ''); $usuario = trim($_POST['usuario'] ?? ''); $password = $_POST['password'] ?? '';
    if ($nombre && preg_match('/^[A-Za-z0-9._-]{3,50}$/', $usuario) && strlen($password) >= 8) {
        db()->prepare("INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (?, ?, ?, 'Administrador')")->execute([$nombre, $usuario, password_hash($password, PASSWORD_DEFAULT)]);
        flash('success', 'Administrador creado. Ya puedes iniciar sesión.'); redirect('/login.php');
    }
    flash('error', 'Revisa los datos. La contraseña debe tener al menos 8 caracteres.');
}
$page_title='Configuración inicial'; require __DIR__ . '/includes/header.php';
?>
<main class="login-page"><section class="login-card"><h1>Configuración inicial</h1><p>Crea la primera cuenta administradora.</p><?php display_flash(); ?><form method="post" class="form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Nombre completo<input name="nombre" required></label><label>Usuario<input name="usuario" required pattern="[A-Za-z0-9._-]+"></label><label>Contraseña<input type="password" name="password" required minlength="8"></label><button>Crear administrador</button></form></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
