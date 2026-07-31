<?php
require_once __DIR__ . '/../includes/auth.php'; require_login(); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('pacientes/listar.php'); verify_csrf(); $id = (int) ($_POST['id'] ?? 0);
if ($id && in_array($_POST['estado'] ?? '', ['0', '1'], true)) { $estado = (int) $_POST['estado']; db()->prepare('UPDATE pacientes SET estado = ? WHERE id = ?')->execute([$estado, $id]); flash('success', $estado ? 'Paciente activado.' : 'Paciente desactivado.'); }
redirect('pacientes/listar.php');
