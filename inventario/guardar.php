<?php
require_once __DIR__ . '/../includes/auth.php'; require_login(); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('inventario/listar.php'); verify_csrf();
$medicationId = (int) ($_POST['medicamento_id'] ?? 0); $type = $_POST['tipo'] ?? ''; $quantity = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT); $notes = trim($_POST['observaciones'] ?? '') ?: null;
if (!$medicationId || !in_array($type, ['ENTRADA', 'SALIDA', 'AJUSTE'], true) || $quantity === false || $quantity === 0 || (($type === 'ENTRADA' || $type === 'SALIDA') && $quantity < 1)) { flash('error', 'Revisa los datos del movimiento.'); redirect('inventario/nuevo.php'); }
$pdo = db();
try {
    $pdo->beginTransaction();
    $statement = $pdo->prepare('SELECT id, nombre, stock FROM medicamentos WHERE id = ? AND estado = 1 FOR UPDATE'); $statement->execute([$medicationId]); $medication = $statement->fetch();
    if (!$medication) throw new RuntimeException('El medicamento no está disponible.');
    $previous = (int) $medication['stock']; $change = $type === 'SALIDA' ? -$quantity : $quantity; $new = $previous + $change;
    if ($new < 0) throw new RuntimeException('No hay stock suficiente para registrar esta salida.');
    $pdo->prepare('UPDATE medicamentos SET stock = ? WHERE id = ?')->execute([$new, $medicationId]);
    $pdo->prepare('INSERT INTO movimientos_inventario (medicamento_id,tipo,cantidad,stock_anterior,stock_nuevo,usuario_id,observaciones) VALUES (?,?,?,?,?,?,?)')->execute([$medicationId,$type,$change,$previous,$new,$_SESSION['user']['id'],$notes]);
    $pdo->commit(); flash('success', 'Movimiento guardado. Stock actual de ' . $medication['nombre'] . ': ' . $new . '.');
} catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'No se pudo registrar el movimiento.'); }
redirect('inventario/listar.php');
