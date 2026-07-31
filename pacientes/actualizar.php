<?php
require_once __DIR__ . '/../includes/auth.php'; require_login(); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('pacientes/listar.php'); verify_csrf(); $id = (int) ($_POST['id'] ?? 0);
$data = [trim($_POST['documento'] ?? ''), trim($_POST['nombres'] ?? ''), trim($_POST['apellidos'] ?? ''), $_POST['fecha_nacimiento'] ?: null, trim($_POST['telefono'] ?? '') ?: null, trim($_POST['direccion'] ?? '') ?: null, trim($_POST['diagnostico'] ?? '') ?: null, trim($_POST['observaciones'] ?? '') ?: null, $id];
if (!$id || $data[0] === '' || $data[1] === '' || $data[2] === '') { flash('error', 'Revisa los datos obligatorios.'); redirect('pacientes/listar.php'); }
try { db()->prepare('UPDATE pacientes SET documento=?,nombres=?,apellidos=?,fecha_nacimiento=?,telefono=?,direccion=?,diagnostico=?,observaciones=? WHERE id=?')->execute($data); flash('success', 'Paciente actualizado correctamente.'); } catch (PDOException $e) { flash('error', 'No se pudo guardar: el documento ya existe.'); }
redirect('pacientes/listar.php');
