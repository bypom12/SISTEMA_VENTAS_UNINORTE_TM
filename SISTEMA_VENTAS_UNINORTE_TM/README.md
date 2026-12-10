# SISTEMA_VENTAS_UNINORTE_TM
Sistema de Punto de Venta (PHP, MySQL/PDO, JavaScript/AJAX, plantilla BRACKET) con arquitectura MVC.

## Módulos
- **Login / Logout** (`view/Login`, `controller/login.php`): `password_verify()`, sesiones, solo usuarios con `est = 1`.
- **Dashboard** (`view/HOME`): tarjetas de productos activos / inactivos / total obtenidas con SQL.
- **Usuarios** (`view/Usuario`, `controller/usuario.php`, `model/Usuario.php`): CRUD con `password_hash()`, búsqueda en vivo, eliminación lógica (`est = 0` + `fech_elim`).
- **Productos** (`view/MntProducto`, `controller/producto.php`, `model/Producto.php`): CRUD con eliminación lógica.

## Instalación
1. Crear la base y tablas: importar `database/ventas.sql` (phpMyAdmin o `mysql < database/ventas.sql`).
2. Copiar `config/config.example.php` a `config/config.php` y completar host, base, usuario y clave.
3. Abrir `index.php`. Si no hay usuarios, el login muestra **Crear primer usuario** (solo disponible mientras la tabla está vacía).
   Luego, desde **Mantenimiento > Usuarios**, se pueden registrar más usuarios.

`config/config.php` está en `.gitignore`: **no se sube al repositorio** (contiene credenciales).

## Despliegue en hosting gratuito (InfinityFree / similar)
1. Crear cuenta y un sitio; en el panel crear una base MySQL (anotar host, nombre, usuario y clave que asigna el hosting).
2. Abrir phpMyAdmin, seleccionar esa base e importar `database/ventas.sql` (borrar antes las líneas `CREATE DATABASE` y `USE ventas`, el hosting asigna otro nombre).
3. Subir (FTP o administrador de archivos) el contenido del proyecto a `htdocs/`, respetando carpetas `config/ controller/ model/ view/ public/`.
4. Crear en el servidor `config/config.php` con los datos reales de la base del hosting.
5. Entrar a la URL pública, crear el primer usuario desde el login y verificar todos los módulos.
