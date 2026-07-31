<?php
require_once __DIR__ . '/../includes/auth.php'; require_login(); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('medicamentos/listar.php'); verify_csrf(); $id = (int) ($_POST['id'] ?? 0); $estado = $_POST['estado'] ?? '';
if ($id && in_array($estado, ['0', '1'], true)) { db()->prepare('UPDATE medicamentos SET estado = ? WHERE id = ?')->execute([(int) $estado, $id]); flash('success', $estado === '1' ? 'Medicamento activado.' : 'Medicamento desactivado.'); }
redirect('medicamentos/listar.php');
