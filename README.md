# BookManager

Proyecto final individual de programación web (PW).

Aplicación CRUD de gestión de tiendas y títulos, desarrollada con PHP 8, PDO, MySQL y Bootstrap 5.

## Requisitos

- PHP 8.0 o superior con las extensiones `pdo` y `pdo_mysql`.
- MySQL 5.7+ o MariaDB 10.3+.
- Un servidor web local (por ejemplo, Apache de XAMPP).

## Puesta en marcha

1. Crea una base de datos llamada `dblibreria` y selecciónala en phpMyAdmin. Importa [`database/schema.sql`](database/schema.sql); crea las tablas necesarias y registros iniciales de ejemplo. En hostings que asignan un nombre prefijado, selecciona esa base de datos antes de importar.
2. Configura las variables de entorno `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`, o copia `config/database.local.example.php` como `config/database.local.php` y actualiza sus valores. El archivo local está excluido de Git. Los valores predeterminados son para una instalación local común (`127.0.0.1`, `dblibreria`, `root`, contraseña vacía).
3. Coloca la carpeta del proyecto en el directorio web, por ejemplo `htdocs/bookmanager`.
4. Abre `http://localhost/bookmanager/`.

También se puede iniciar el servidor integrado de PHP desde la raíz del proyecto:

```sh
php -S localhost:8000
```

Luego visita `http://localhost:8000/`.

En Windows, si MySQL no está corriendo como servicio, inicia el servidor local con `.\database\start-mysql.ps1` desde PowerShell y deja esa ventana abierta mientras uses la aplicación. Deténlo con `Ctrl+C`. En el equipo donde se configuró el proyecto, la base de datos `dblibreria` y el archivo local de credenciales ya están preparados.

## Módulos

- **Tiendas:** listado, alta, edición y eliminación con los campos del esquema `dblibreria`.
- **Títulos:** listado, alta, edición y eliminación; la editorial se selecciona desde `publicadores`.
- **Panel:** resumen de títulos, tiendas, editoriales y títulos recientes.

Los modelos concentran las consultas PDO preparadas. Los formularios validan campos en el servidor, escapan los valores mostrados y usan token CSRF; las eliminaciones requieren confirmación por POST.

## Despliegue

En el hosting, importa las tablas desde phpMyAdmin y configura las variables `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` o crea `config/database.local.php` con las credenciales de producción. No guardes contraseñas reales en el repositorio. Sube el contenido del proyecto al directorio público del sitio y prueba ambas secciones del CRUD.
