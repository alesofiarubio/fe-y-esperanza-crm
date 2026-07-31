<?php
require_once __DIR__ . '/config/app.php'; require_once __DIR__ . '/config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/login.php');
verify_csrf();
$usuario = trim($_POST['usuario'] ?? ''); $password = $_POST['password'] ?? '';
$stmt = db()->prepare('SELECT id, nombre, usuario, password, rol FROM usuarios WHERE usuario = ? AND estado = 1 LIMIT 1');
$stmt->execute([$usuario]); $user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password'])) { flash('error', 'Usuario o contraseña incorrectos.'); redirect('/login.php'); }
session_regenerate_id(true); unset($user['password']); $_SESSION['user'] = $user;
redirect('/dashboard.php');
