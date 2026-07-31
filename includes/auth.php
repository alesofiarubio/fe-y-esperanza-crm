<?php
require_once __DIR__ . '/../config/app.php';

function logged_in(): bool { return isset($_SESSION['user']); }

function require_login(): void
{
    if (!logged_in()) {
        flash('error', 'Inicia sesión para continuar.');
        redirect('/login.php');
    }
}

function require_role(string $role): void
{
    require_login();
    if ($_SESSION['user']['rol'] !== $role) {
        http_response_code(403);
        exit('No tienes permiso para acceder a esta sección.');
    }
}
