# Guía de Inicialización Local — Sistema PetShop

> **Sistema de Gestión de Inventario y Punto de Venta**
> **Stack:** Laravel 13 · PHP 8.3+ · MySQL 8 (Docker) · Vite + Tailwind
> **Última actualización:** Noviembre 2026

Esta guía explica cómo levantar el proyecto **desde cero en una PC nueva**: instalar
las herramientas necesarias, clonar el repositorio, configurar el entorno y arrancar
la aplicación. Está pensada para ejecutar los comandos en orden, de arriba hacia abajo.

---

## Índice

1. [Instalar herramientas (PC nueva)](#1-instalar-herramientas-pc-nueva)
2. [Clonar el repositorio](#2-clonar-el-repositorio)
3. [Instalar dependencias](#3-instalar-dependencias)
4. [Configurar el entorno (.env)](#4-configurar-el-entorno-env)
5. [Levantar la base de datos](#5-levantar-la-base-de-datos)
6. [Ejecutar migraciones y seeders](#6-ejecutar-migraciones-y-seeders)
7. [Arrancar la aplicación](#7-arrancar-la-aplicación)
8. [Usuarios por defecto](#8-usuarios-por-defecto)
9. [Ejecutar los tests](#9-ejecutar-los-tests)
10. [Solución de problemas](#10-solución-de-problemas)

---

## 1. Instalar herramientas (PC nueva)

Estos pasos son para una máquina sin nada instalado. Si ya tenés alguna herramienta,
saltá a su verificación al final.

### 1.1 PHP y Composer

| Herramienta | Versión mínima |
|---|---|
| PHP | 8.3 |
| Composer | 2.x |

**Arch Linux:**

```bash
sudo pacman -S php composer
```

**Debian/Ubuntu:**

```bash
sudo apt update
sudo apt install php-cli php-mysql php-sqlite3 php-mbstring php-xml php-curl php-zip unzip curl
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

**Windows (PowerShell como Administrador):**

```powershell
# Opción A — Chocolatey (recomendada)
choco install php composer

# Opción B — manual: descargá PHP de https://windows.php.net/download
#   1. Extraé el zip en C:\php
#   2. Agregá C:\php al PATH del sistema
#   3. Descargá e instalá Composer desde https://getcomposer.org/Composer-Setup.exe
```

### 1.2 Habilitar `pdo_mysql`

La aplicación usa **MySQL**, por lo que PHP necesita el driver `pdo_mysql`.

- **Arch Linux** (viene compilado pero deshabilitado por defecto):
  ```bash
  sudo sed -i 's/^;extension=pdo_mysql/extension=pdo_mysql/' /etc/php/php.ini
  ```
- **Debian/Ubuntu:** el paquete `php-mysql` del paso anterior ya lo habilita.
- **Windows:** abrí el `php.ini` (el que está en tu carpeta de PHP, p. ej. `C:\php\php.ini`)
  y descomentá estas dos líneas (sacales el `;` del inicio):

  ```ini
  extension_dir = "ext"
  extension=pdo_mysql
  ```

  > Si usás Chocolatey, el `php.ini` suele estar en `C:\tools\php\php.ini`.

### 1.3 Node.js y npm

| Herramienta | Versión mínima |
|---|---|
| Node.js | 20 |
| npm | 10 |

**Arch Linux:**

```bash
sudo pacman -S nodejs npm
```

**Debian/Ubuntu (vía NodeSource):**

```bash
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs
```

**Windows:**

```powershell
# Chocolatey
choco install nodejs-lts
# o con winget
winget install OpenJS.NodeJS.LTS
```

### 1.4 Docker y Docker Compose

| Herramienta | Versión mínima |
|---|---|
| Docker | 24 |
| Docker Compose | v2 |

**Arch Linux:**

```bash
sudo pacman -S docker docker-compose
sudo systemctl enable --now docker        # arranca Docker al iniciar el sistema
sudo usermod -aG docker "$USER"           # usa Docker sin sudo (cerrá sesión y volvé a entrar)
```

**Debian/Ubuntu (repo oficial):**

```bash
curl -fsSL https://get.docker.com | sudo sh
sudo usermod -aG docker "$USER"           # cerrá sesión y volvé a entrar
```

**Windows:**

1. Instalá **Docker Desktop** desde https://www.docker.com/products/docker-desktop
   (usa el backend **WSL 2**; el instalador te guía para habilitarlo).
2. Abrí Docker Desktop y esperá a que el motor quede "Running".
3. Verificá desde PowerShell: `docker compose version`.

### 1.5 Verificar todo

```bash
php -v && composer --version && node -v && npm -v
php -m | grep pdo_mysql      # debe imprimir "pdo_mysql"
docker compose version       # debe responder con la versión
```

---

## 2. Clonar el repositorio

> **Nota para Windows:** todos los comandos de esta guía están en Bash. En Windows,
> usá **Git Bash** (se instala con Git for Windows) y van a funcionar tal cual. Si
> preferís PowerShell, reemplazá `cp` por `Copy-Item` y las variables de entorno
> inline (ver sección 6).

Necesitás `git`. Si no lo tenés: `sudo pacman -S git` (Arch), `sudo apt install git`
(Debian/Ubuntu) o descargá **Git for Windows** desde https://git-scm.com.

```bash
git clone <url-del-repositorio> petshop-laravel
cd petshop-laravel
```

---

## 3. Instalar dependencias

Dependencias de PHP (Laravel, Breeze, dompdf, etc.):

```bash
composer install
```

Dependencias de frontend (Vite, Tailwind, Chart.js):

```bash
npm install
npm run build
```

---

## 4. Configurar el entorno (.env)

```bash
cp .env.example .env
php artisan key:generate
```

El `.env` ya viene preconfigurado para MySQL con el usuario de menor privilegio. Si usás los valores por defecto, no hace falta tocar nada:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petshop
DB_USERNAME=petshop_user
DB_PASSWORD=petshop_password

# Contraseña root usada SOLO para migraciones (DDL).
DB_ROOT_PASSWORD=root_secret
```

> **Importante:** la app corre con `petshop_user` (solo `SELECT`, `INSERT`, `UPDATE`, `DELETE`).
> Los cambios de esquema (migraciones) se ejecutan con `root`.

---

## 5. Levantar la base de datos

```bash
docker compose up -d
```

Esto:

1. Descarga la imagen `mysql:8.4` (la primera vez tarda unos minutos).
2. Crea la base `petshop`.
3. Ejecuta `database/init/01-init.sql`, que crea el usuario `petshop_user` con permisos DML limitados.

Verificá que esté sano:

```bash
docker compose ps        # STATUS debe ser "healthy"
```

---

## 6. Ejecutar migraciones y seeders

Como la app usa un usuario sin permisos de DDL, las migraciones se corren **como root**:

```bash
DB_USERNAME=root DB_PASSWORD=root_secret php artisan migrate --seed
```

> **PowerShell (Windows):** las variables de entorno inline de arriba no funcionan.
> Usá Git Bash, o bien:
> ```powershell
> $env:DB_USERNAME="root"; $env:DB_PASSWORD="root_secret"; php artisan migrate --seed
> ```

Esto crea el esquema completo (tablas, índices, **vista `product_stock_summary`** y **triggers de auditoría**) y carga los datos de prueba.

Para resetear la base desde cero en cualquier momento:

```bash
DB_USERNAME=root DB_PASSWORD=root_secret php artisan migrate:fresh --seed
```

---

## 7. Arrancar la aplicación

Servidor de desarrollo de Laravel:

```bash
php artisan serve
```

Abrí `http://localhost:8000`.

> Para desarrollo con recarga automática del frontend (Vite), corré `npm run dev` en otra terminal.

---

## 8. Usuarios por defecto

Los seeders crean dos usuarios con roles distintos:

| Rol | Email | Contraseña | Acceso |
|---|---|---|---|
| Administrador | `admin@petshop.com` | `password` | Todo (proveedores, compras, settings, reportes) |
| Vendedor | `vendedor@petshop.com` | `password` | POS, ventas, clientes y productos |

---

## 9. Ejecutar los tests

La suite corre sobre **SQLite en memoria** (no usa la base MySQL):

```bash
php artisan test
```

---

## 10. Solución de problemas

| Problema | Causa probable | Solución |
|---|---|---|
| `could not find driver` | `pdo_mysql` deshabilitado | Habilitá la extensión (ver [Requisitos](#1-requisitos-previos)) |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL no está levantado | `docker compose up -d` y esperá a que quede `healthy` |
| `Access denied for user 'petshop_user'` | Se intentó migrar con el usuario de la app | Migrá con root (`DB_USERNAME=root DB_PASSWORD=root_secret`) |
| El contenedor no levanta con cambios en `init.sql` | El volumen ya fue inicializado | `docker compose down -v && docker compose up -d` (borra los datos) |
| Puerto 3306 ocupado | Otra instancia de MySQL local | Cambiá `DB_PORT` en `.env` y `docker-compose.yml` |
