<?php
require_once __DIR__ . '/../includes/auth.php'; require_login(); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('medicamentos/listar.php'); verify_csrf();
$id = (int) ($_POST['id'] ?? 0); $nombre = trim($_POST['nombre'] ?? ''); $presentacion = trim($_POST['presentacion'] ?? ''); $concentracion = trim($_POST['concentracion'] ?? '') ?: null; $laboratorio = trim($_POST['laboratorio'] ?? '') ?: null; $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]); $minimo = filter_input(INPUT_POST, 'stock_minimo', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if (!$id || $nombre === '' || $presentacion === '' || $stock === false || $minimo === false) { flash('error', 'Revisa los datos obligatorios y las cantidades.'); redirect('medicamentos/listar.php'); }
db()->prepare('UPDATE medicamentos SET nombre=?,presentacion=?,concentracion=?,laboratorio=?,stock=?,stock_minimo=? WHERE id=?')->execute([$nombre,$presentacion,$concentracion,$laboratorio,$stock,$minimo,$id]); flash('success', 'Medicamento actualizado correctamente.'); redirect('medicamentos/listar.php');
