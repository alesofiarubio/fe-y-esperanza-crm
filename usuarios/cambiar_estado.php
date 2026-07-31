<?php
require_once __DIR__ . '/../includes/auth.php'; require_role('Administrador'); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/usuarios/listar.php'); verify_csrf(); $id=(int)($_POST['id']??0);
if ($id > 0 && $id !== (int)$_SESSION['user']['id']) { db()->prepare('UPDATE usuarios SET estado = CASE WHEN estado = 1 THEN 0 ELSE 1 END WHERE id = ?')->execute([$id]); flash('success','Estado actualizado.'); }
redirect('/usuarios/listar.php');
