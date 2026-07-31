<?php
require_once __DIR__ . '/../includes/auth.php'; require_login(); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('pacientes/listar.php'); verify_csrf();
$data = [trim($_POST['documento'] ?? ''), trim($_POST['nombres'] ?? ''), trim($_POST['apellidos'] ?? ''), $_POST['fecha_nacimiento'] ?: null, trim($_POST['telefono'] ?? '') ?: null, trim($_POST['direccion'] ?? '') ?: null, trim($_POST['diagnostico'] ?? '') ?: null, trim($_POST['observaciones'] ?? '') ?: null, $_SESSION['user']['id']];
if ($data[0] === '' || $data[1] === '' || $data[2] === '') { flash('error', 'Documento, nombres y apellidos son obligatorios.'); redirect('pacientes/nuevo.php'); }
try { db()->prepare('INSERT INTO pacientes (documento,nombres,apellidos,fecha_nacimiento,telefono,direccion,diagnostico,observaciones,creado_por) VALUES (?,?,?,?,?,?,?,?,?)')->execute($data); flash('success', 'Paciente registrado correctamente.'); } catch (PDOException $e) { flash('error', 'Ya existe un paciente con ese documento.'); redirect('pacientes/nuevo.php'); }
redirect('pacientes/listar.php');
