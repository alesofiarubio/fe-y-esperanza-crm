# Campamento Fe y Esperanza CRM

Base modular para la gestión de logística médica, construida con PHP, MySQL, HTML, CSS y JavaScript.

## Instalación

1. Importa [`database/schema.sql`](database/schema.sql) en MySQL (por ejemplo, desde phpMyAdmin).
2. Ajusta las credenciales de MySQL en [`config/database.php`](config/database.php).
3. Coloca el proyecto en el directorio público de Apache/XAMPP y abre `http://localhost/instalar.php`.
4. Crea el administrador inicial e inicia sesión.

Las rutas parten de la raíz del servidor (`/login.php`). Si usas una subcarpeta, configura un VirtualHost o adapta dichas rutas antes de desplegar.

## Módulos

- Autenticación y protección de sesión.
- Usuarios con roles Administrador y Logística.
- Dashboard inicial.
- Esquema de datos para pacientes, medicamentos, tratamientos, inventario y auditoría.
