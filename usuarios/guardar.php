<?php
require_once __DIR__ . '/../includes/auth.php'; require_role('Administrador'); require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/usuarios/listar.php'); verify_csrf();
$nombre=trim($_POST['nombre']??''); $usuario=trim($_POST['usuario']??''); $password=$_POST['password']??''; $rol=$_POST['rol']??'';
if ($nombre==='' || !preg_match('/^[A-Za-z0-9._-]{3,50}$/', $usuario) || strlen($password)<8 || !in_array($rol,['Administrador','Logistica'],true)) { flash('error','Revisa los datos. La contraseña debe tener al menos 8 caracteres.'); redirect('/usuarios/nuevo.php'); }
try { db()->prepare('INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (?, ?, ?, ?)')->execute([$nombre,$usuario,password_hash($password,PASSWORD_DEFAULT),$rol]); flash('success','Usuario creado correctamente.'); } catch (PDOException $e) { flash('error','El nombre de usuario ya existe.'); }
redirect('/usuarios/listar.php');
