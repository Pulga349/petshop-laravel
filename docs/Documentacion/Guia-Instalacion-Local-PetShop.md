# Guia de instalacion local - PetShop

Esta guia explica como instalar y ejecutar PetShop en una computadora nueva, principalmente en Windows. El proyecto es una aplicacion Laravel con PHP, SQLite, Node.js, npm, Vite y TailwindCSS.

## 1. Requisitos

Instala los siguientes programas antes de comenzar:

| Herramienta | Version recomendada | Para que se usa |
|---|---:|---|
| Git | Version actual | Descargar el proyecto |
| PHP | 8.3 o superior | Ejecutar Laravel |
| Composer | Version actual | Instalar dependencias PHP |
| Node.js | Version LTS | Compilar los recursos frontend |
| npm | Incluido con Node.js | Instalar dependencias JavaScript |

Laravel usa SQLite por defecto, por lo que no es necesario instalar MySQL para una instalacion basica.

### Enlaces oficiales

- Git: <https://git-scm.com/downloads>
- PHP para Windows: <https://windows.php.net/download/>
- Composer: <https://getcomposer.org/download/>
- Node.js LTS: <https://nodejs.org/en/download>

Durante la instalacion de Node.js, deja activada la opcion para agregarlo al `PATH`.

## 2. Verificar las herramientas

Abre PowerShell o CMD y ejecuta:

```powershell
git --version
php -v
composer --version
node -v
npm -v
```

Si alguno de los comandos no se reconoce, cierra y vuelve a abrir la terminal. Si el problema continua, revisa que el programa este instalado y agregado al `PATH`.

## 3. Descargar el proyecto

### Opcion A: usando Git

En la terminal, ubicate en la carpeta donde quieras guardar el proyecto y ejecuta:

```powershell
git clone URL_DEL_REPOSITORIO petshop-laravel
cd petshop-laravel
```

Reemplaza `URL_DEL_REPOSITORIO` por la URL real del repositorio.

### Opcion B: usando un archivo ZIP

1. Descarga el proyecto como ZIP.
2. Extraelo en una carpeta, por ejemplo `C:\Proyectos\petshop-laravel`.
3. Abre PowerShell dentro de esa carpeta.

En los pasos siguientes, todos los comandos deben ejecutarse desde la carpeta raiz del proyecto, donde se encuentran `artisan`, `composer.json` y `package.json`.

## 4. Instalar las dependencias

Ejecuta:

```powershell
composer install
npm install
```

`composer install` instala las dependencias PHP y `npm install` instala las dependencias frontend.

## 5. Crear la configuracion local

En PowerShell, copia el archivo de configuracion de ejemplo:

```powershell
Copy-Item .env.example .env
```

Luego genera la clave de la aplicacion:

```powershell
php artisan key:generate
```

El archivo `.env` contiene configuracion local y no debe subirse al repositorio.

## 6. Configurar la base de datos SQLite

El proyecto ya esta configurado para usar SQLite. Comprueba que exista el archivo:

```powershell
Test-Path database\database.sqlite
```

Si el resultado es `False`, crealo vacio:

```powershell
New-Item database\database.sqlite -ItemType File
```

En `.env` debe estar esta configuracion:

```dotenv
DB_CONNECTION=sqlite
```

No es necesario completar `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` ni `DB_PASSWORD` cuando se usa SQLite.

## 7. Crear las tablas y cargar datos de prueba

Para una instalacion nueva con datos de ejemplo, ejecuta:

```powershell
php artisan migrate:fresh --seed
```

Este comando crea las tablas y carga proveedores, clientes, productos, compras, ventas y un usuario administrador.

> **Importante:** `migrate:fresh` borra todas las tablas y sus datos. Usalo solo al instalar el proyecto o cuando quieras reiniciar la base de datos local.

Si queres conservar una base existente y ejecutar solo las migraciones pendientes, usa:

```powershell
php artisan migrate
```

## 8. Crear el enlace para archivos subidos

El proyecto permite almacenar imagenes de productos y logos de proveedores. Ejecuta una vez:

```powershell
php artisan storage:link
```

## 9. Compilar los recursos frontend

Para generar una compilacion lista para usar:

```powershell
npm run build
```

## 10. Ejecutar el proyecto

Abre una terminal y ejecuta:

```powershell
php artisan serve
```

Luego abre en el navegador:

```text
http://127.0.0.1:8000
```

Para trabajar con recarga automatica de estilos y scripts, deja `php artisan serve` ejecutandose en una terminal y, en otra, ejecuta:

```powershell
npm run dev
```

Tambien podes usar el comando combinado del proyecto:

```powershell
composer run dev
```

Este comando inicia el servidor Laravel, Vite, la cola y los logs en paralelo.

## 11. Usuario de prueba

Si ejecutaste `migrate:fresh --seed`, podes iniciar sesion con:

```text
Email: admin@petshop.com
Contraseña: password
```

Cambiala desde el perfil si la aplicacion se va a usar fuera de un entorno local.

## 12. Comprobar que la instalacion funciona

Desde la raiz del proyecto, ejecuta los tests:

```powershell
php artisan test
```

Tambien podes comprobar el estado de Laravel con:

```powershell
php artisan about
```

## 13. Configuracion alternativa con MySQL

SQLite es la opcion recomendada para una instalacion simple. Si preferis MySQL, instala MySQL o MariaDB y crea una base de datos, por ejemplo `petshop`.

Luego modifica `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petshop
DB_USERNAME=root
DB_PASSWORD=TU_CONTRASENA
```

Asegurate de que el servidor MySQL este iniciado y ejecuta:

```powershell
php artisan migrate:fresh --seed
```

Para MySQL, PHP debe tener habilitada la extension `pdo_mysql`. Para SQLite, debe estar habilitada `pdo_sqlite`.

## 14. Problemas frecuentes

### `php` no se reconoce como comando

PHP no esta instalado o su carpeta no esta agregada al `PATH`. Instala PHP y reinicia la terminal.

### `composer` no se reconoce como comando

Instala Composer y verifica que este configurado para usar el PHP correcto:

```powershell
composer diagnose
```

### No se puede abrir la base de datos SQLite

Verifica que exista `database\database.sqlite` y que PHP tenga habilitada la extension `pdo_sqlite`:

```powershell
php -m | Select-String pdo_sqlite
```

### Error `Vite manifest not found`

Compila los recursos frontend:

```powershell
npm install
npm run build
```

### Las imagenes no se muestran

Ejecuta nuevamente:

```powershell
php artisan storage:link
```

### Cambie el archivo `.env` y la aplicacion no toma los cambios

Limpia la configuracion cacheada:

```powershell
php artisan config:clear
php artisan cache:clear
```

### Quiero empezar de nuevo con los datos demo

Ejecuta:

```powershell
php artisan migrate:fresh --seed
```

Recorda que este comando elimina los datos actuales de la base local.

## 15. Comandos habituales

```powershell
# Iniciar servidor Laravel
php artisan serve

# Iniciar Vite en modo desarrollo
npm run dev

# Compilar frontend para produccion
npm run build

# Ejecutar migraciones pendientes
php artisan migrate

# Reiniciar base y cargar datos demo
php artisan migrate:fresh --seed

# Ejecutar tests
php artisan test

# Limpiar caches
php artisan optimize:clear
```
