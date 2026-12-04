# Guía de instalación desde 0 — Netbook Windows con XAMPP

> **Objetivo:** instalar PetShop en una netbook Windows nueva y levantar MySQL con phpMyAdmin para la defensa.
> **Ruta:** XAMPP (MySQL + phpMyAdmin) + PHP 8.3 + Composer + Node + Git.

---

## 0. Antes de empezar

Necesitás internet para bajar las herramientas. La netbook debe tener al menos ~4 GB de RAM libre y ~5 GB de espacio en disco.

---

## 1. Instalar las herramientas

### 1.1 Git (para clonar el repositorio)

Descargá e instalá **Git for Windows**: <https://git-scm.com/download/win>

- En el instalador, aceptá todo por defecto.
- Elegí **"Git from the command line and also from 3rd-party software"**.

Verificá abriendo **PowerShell**:

```powershell
git --version
```

### 1.2 XAMPP (MySQL + phpMyAdmin)

Descargá **XAMPP** (versión última): <https://www.apachefriends.org>

- Instalalo en `C:\xampp` (por defecto).
- Durante la instalación, **desmarcá** "Learn more" y aceptá.
- Si te pide desactivar el UAC, aceptá y reiniciá.

Abrí el **XAMPP Control Panel** (`C:\xampp\xampp-control.exe`) y poné en **Start**:

- ✅ **Apache**
- ✅ **MySQL**

> Si Apache falla por el puerto 80, editá `C:\xampp\apache\conf\httpd.conf` y cambiá `Listen 80` por `Listen 8080`. Después accedé a phpMyAdmin en `http://localhost:8080/phpmyadmin`.

### 1.3 PHP 8.3 (para Laravel)

> **Importante:** el PHP que trae XAMPP suele ser 8.2, pero Laravel necesita **8.3 o superior**. Instalá uno aparte para el proyecto.

**Opción A — Chocolatey (recomendada):**

```powershell
# Abrir PowerShell como Administrador
choco install php -y
```

Si no tenés Chocolatey, instalalo primero: <https://chocolatey.org/install>

**Opción B — Manual:**

1. Descargá el **ZIP de PHP 8.3** (Thread Safe, x64): <https://windows.php.net/download>
2. Extraé a `C:\php`
3. Copiá `C:\php\php.ini-development` a `C:\php\php.ini`
4. Abrí `C:\php\php.ini` y descomentá estas líneas (sacá el `;`):
   ```ini
   extension_dir = "ext"
   extension=pdo_mysql
   extension=mysqli
   extension=mbstring
   extension=openssl
   extension=curl
   extension=fileinfo
   extension=gd
   extension=intl
   extension=zip
   ```
5. Agregá `C:\php` al **PATH del sistema**.

**Verificá** (cerrá y abrí PowerShell):

```powershell
php -v          # debe decir PHP 8.3.x o superior
php -m | findstr pdo_mysql   # debe imprimir pdo_mysql
```

> ⚠️ Asegurate de que `php -v` muestre **8.3+**. Si muestra el 8.2 de XAMPP, es que el PHP de XAMPP está en el PATH primero. En ese caso quitá `C:\xampp\php` del PATH y dejá solo `C:\php`.

### 1.4 Composer

Descargá e instalá **Composer**: <https://getcomposer.org/download>

- En el instalador, seleccioná el PHP que acabás de instalar (el 8.3).

Verificá:

```powershell
composer --version
```

### 1.5 Node.js + npm

Descargá la versión **LTS** de Node.js: <https://nodejs.org>

- Aceptá todo por defecto (marcá la opción de agregar al PATH).

Verificá:

```powershell
node -v
npm -v
```

---

## 2. Clonar el repositorio

En PowerShell, ubicate en la carpeta donde querés el proyecto:

```powershell
cd C:\Users\<tu-usuario>\Desktop
git clone https://github.com/Pulga349/petshop-laravel.git
cd petshop-laravel
```

---

## 3. Instalar dependencias

```powershell
composer install
npm install
npm run build
```

> `composer install` puede tardar unos minutos la primera vez.

---

## 4. Configurar el entorno (.env)

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Editá el `.env` (con el Bloc de notas) y dejá la sección de base de datos así:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petshop
DB_USERNAME=petshop_user
DB_PASSWORD=petshop_password
```

---

## 5. Crear la base de datos y el usuario en MySQL

Abrí **phpMyAdmin**: <http://localhost/phpmyadmin>

### 5.1 Crear la base

1. Clic en **"Nueva"** (menú izquierdo).
2. Nombre: `petshop`
3. Cotejamiento: `utf8mb4_general_ci`
4. **Crear**.

### 5.2 Crear el usuario sin permisos de root

Andá a la pestaña **"Privilegios"** → **"Agregar un usuario de acceso"**:

- **Nombre de usuario:** `petshop_user`
- **Servidor:** `localhost`
- **Contraseña:** `petshop_password` (y repetila)
- **Marcar:** "Crear usuario con los mismos privilegios que root" → **NO lo marques**.

En **"Asignar privilegios de base de datos"**:

- Elegí la base `petshop`.
- Marcá **solo**: `SELECT`, `INSERT`, `UPDATE`, `DELETE`.
- **NO** marques `CREATE`, `ALTER`, `DROP`.

Clic en **"Ir"**.

> Esto cumple la condición del examen: la app corre con un usuario **diferente a root**, con permisos mínimos (solo DML).

---

## 6. Ejecutar migraciones y seeders

Las migraciones crean tablas (eso es DDL), así que se corren **como root**. En PowerShell:

```powershell
$env:DB_USERNAME="root"; $env:DB_PASSWORD=""; php artisan migrate --seed
```

> En XAMPP, el usuario `root` **no tiene contraseña** por defecto.

Esto crea todas las tablas, la **vista `product_stock_summary`**, los **2 triggers de auditoría** y carga los datos de prueba.

**Verificá** que todo quedó bien:

```powershell
php artisan migrate:status
```

---

## 7. Arrancar la aplicación

```powershell
php artisan serve
```

Abrí en el navegador: <http://127.0.0.1:8000>

**Usuarios de prueba** (si corriste `--seed`):

| Rol | Email | Contraseña |
|---|---|---|
| admin | `admin@petshop.com` | `password` |
| vendedor | (ver seeder) | `password` |

---

## 8. Visualizar la base de datos en pantalla (para la defensa)

### 8.1 phpMyAdmin (estructura y datos)

1. Abrí <http://localhost/phpmyadmin>
2. Elegí la base **`petshop`** en el menú izquierdo.
3. Clic en una tabla para ver sus **datos**.
4. Clic en la pestaña **"Estructura"** para ver columnas, tipos e índices.
5. Clic en **"SQL"** para correr consultas en vivo (ej.: `SELECT * FROM product_stock_summary;`).

**Para mostrar la vista:**

- En el menú izquierdo verás `product_stock_summary` con un ícono de vista 👁. Clic para ver su definición y sus datos.

**Para mostrar los triggers:**

- Pestaña superior **"Estructura"** de la base → no los muestra directo. Usá la pestaña **"SQL"** y corré:
  ```sql
  SHOW TRIGGERS;
  ```

### 8.2 DBeaver (diagrama de entidades — recomendado para la defensa)

phpMyAdmin muestra las tablas, pero **no dibuja el diagrama de relaciones**. Para mostrar el **ER diagram**:

1. Descargá **DBeaver** (gratis): <https://dbeaver.io/download>
2. Instalalo y abrilo.
3. **Nueva conexión** → elegí **MariaDB** (XAMPP trae MariaDB, compatible con MySQL).
4. Datos de conexión:
   - **Host:** `localhost`
   - **Port:** `3306`
   - **Database:** `petshop`
   - **Username:** `root`
   - **Password:** *(vacía)*
5. Conectá.
6. En el panel izquierdo, expandí `petshop` → tablas.
7. Seleccioná las tablas (o clic derecho en la base) → **"View Diagram"** / **"Importar diagrama"**.
8. Se genera el **diagrama entidad-relación** con las relaciones. **Exportalo como imagen** para la presentación.

---

## 9. Solución de problemas

### `php` no se reconoce / versión incorrecta
```powershell
php -v
```
Si no es 8.3+, revisá que `C:\php` esté en el PATH y que `C:\xampp\php` NO esté delante.

### `pdo_mysql` no encontrado
Editá `C:\php\php.ini` y descomentá `extension=pdo_mysql`. Reiniciá la terminal.

### `Access denied for user 'petshop_user'`
- Verificá en phpMyAdmin → Privilegios que `petshop_user` existe y tiene permisos sobre `petshop`.
- O corré las migraciones como root (paso 6).

### `SQLSTATE[HY000] [2002] No se puede conectar`
- MySQL no está corriendo. Abrí XAMPP Control Panel y poné **Start** en MySQL.

### `Unknown database 'petshop'`
Creá la base en phpMyAdmin (paso 5.1).

### `Vite manifest not found`
```powershell
npm install
npm run build
```

### Las imágenes no se muestran
```powershell
php artisan storage:link
```

### Quiero resetear todo
```powershell
$env:DB_USERNAME="root"; $env:DB_PASSWORD=""; php artisan migrate:fresh --seed
```

---

## 10. Checklist rápido para la defensa

- [ ] XAMPP: Apache y MySQL corriendo
- [ ] `php -v` muestra 8.3+
- [ ] `composer install`, `npm install`, `npm run build` ejecutados
- [ ] Base `petshop` creada + usuario `petshop_user` (sin CREATE/ALTER/DROP)
- [ ] `php artisan migrate --seed` ejecutado
- [ ] `php artisan serve` corriendo → <http://127.0.0.1:8000>
- [ ] phpMyAdmin abre → <http://localhost/phpmyadmin>
- [ ] DBeaver instalado → diagrama ER exportado
- [ ] Login de prueba funciona (`admin@petshop.com` / `password`)

---

## Resumen de comandos (copiar y pegar)

```powershell
# 1. Clonar
cd C:\Users\<tu-usuario>\Desktop
git clone https://github.com/Pulga349/petshop-laravel.git
cd petshop-laravel

# 2. Dependencias
composer install
npm install
npm run build

# 3. Entorno
Copy-Item .env.example .env
php artisan key:generate

# 4. Migrar (como root, sin contraseña en XAMPP)
$env:DB_USERNAME="root"; $env:DB_PASSWORD=""; php artisan migrate --seed

# 5. Arrancar
php artisan serve
```
