<?php
require_once __DIR__ . '/../includes/auth.php'; require_login(); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('medicamentos/listar.php'); verify_csrf();
$nombre = trim($_POST['nombre'] ?? ''); $presentacion = trim($_POST['presentacion'] ?? ''); $concentracion = trim($_POST['concentracion'] ?? '') ?: null; $laboratorio = trim($_POST['laboratorio'] ?? '') ?: null; $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]); $minimo = filter_input(INPUT_POST, 'stock_minimo', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if ($nombre === '' || $presentacion === '' || $stock === false || $minimo === false) { flash('error', 'Revisa los datos obligatorios y las cantidades.'); redirect('medicamentos/nuevo.php'); }
db()->prepare('INSERT INTO medicamentos (nombre,presentacion,concentracion,laboratorio,stock,stock_minimo) VALUES (?,?,?,?,?,?)')->execute([$nombre,$presentacion,$concentracion,$laboratorio,$stock,$minimo]);
flash('success', 'Medicamento registrado correctamente.'); redirect('medicamentos/listar.php');
