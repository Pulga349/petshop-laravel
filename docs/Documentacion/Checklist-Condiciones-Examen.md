# Checklist - Condiciones para rendir examen final (tercer año)

> Verificación del proyecto **PetShop (Laravel)** contra las condiciones oficiales del examen.
> Fecha de revisión: 11/11/2026 — Rama `main` (commit `d31bd3d` + cambios sin commitear).

---

## Base de Datos II

| # | Condición | Estado | Evidencia / Observación |
|---|---|:---:|---|
| 1 | Diseño de la BD del proyecto completo, con las migraciones correspondientes en Laravel | ✅ Cumplido | 23 migraciones en `database/migrations` (tablas, alteraciones, categorías, índices de rendimiento) |
| 2 | Llenado de la BD con Seeders y Factories desde Laravel | ✅ Cumplido | `DatabaseSeeder` + 6 seeders (`Category`, `Client`, `Product`, `Purchase`, `Sale`, `Supplier`) y 8 factories |
| 3 | Cómo implementarían una **vista** y un **trigger** en dicha BD | ✅ Cumplido | Vista `product_stock_summary` + triggers de auditoría `stock_movements` (migración `2026_11_11_000002`). Ver `docs/Documentacion/BD-vista-trigger.md` |
| 4 | Que la BD se utilice desde Laravel con un **usuario diferente a root** con los permisos necesarios | ✅ Cumplido | MySQL 8 vía Docker Compose + usuario `petshop_user` con permisos `SELECT, INSERT, UPDATE, DELETE` (sin DDL). `.env` apunta a MySQL |

---

## Programación II

| # | Condición | Estado | Evidencia / Observación |
|---|---|:---:|---|
| 1 | Pantalla de login | ✅ Cumplido | Laravel Breeze (`resources/views/auth/login.blade.php`) |
| 2 | Dashboard de acuerdo a los requerimientos | ✅ Cumplido | `DashboardController` + `dashboard.blade.php` (KPIs, últimas operaciones, stock bajo, gráfico) |
| 3 | Un CRUD completo sobre tabla **sin FK** y otro sobre tabla **con FK** (con sesiones y paginación) | ✅ Cumplido | CRUDs de `clients` (sin FK), `products`, `suppliers`, `purchases`, `sales` (con FK). Paginación `paginate(15)` en todos los índices. Sesiones vía `SESSION_DRIVER=database` |
| 4 | Al menos un **reporte** (con filtros) que se pueda **imprimir/exportar** (PDF/Excel) y al menos un **gráfico** | ✅ Cumplido | Gráfico de tendencia ✅ + reporte de ventas con filtros (fecha/cliente/categoría) y exportación PDF (`ReportController`, dompdf). Ruta `/reports/sales` |
| 5 | Al menos **dos roles** de usuarios (administrador + otro con funciones específicas) | ✅ Cumplido | Columna `role` en `users`, middleware `role:admin`, roles `admin` y `vendedor` con permisos diferenciados. Seeders de ambos roles |

---

## Detalle de lo implementado

### 1. Vista y trigger en la BD (BD II #3)

**Resuelto** en la migración `2026_11_11_000002_create_stock_summary_view_and_triggers.php`:
- **Vista** `product_stock_summary`: consolida stock neto por producto (`initial_stock + compras - ventas`).
- **Triggers** de auditoría: `trg_purchase_details_after_insert` y `trg_sale_details_after_insert` registran cada movimiento en la tabla `stock_movements`.
- DDL portable entre SQLite (tests) y MySQL (producción). Documentado en `docs/Documentacion/BD-vista-trigger.md`.

### 2. Usuario de BD distinto de root (BD II #4)

**Resuelto** con MySQL 8 vía Docker Compose:
- `docker-compose.yml` levanta MySQL 8.4; `database/init/01-init.sql` crea `petshop_user` con permisos limitados (`SELECT, INSERT, UPDATE, DELETE`) sobre `petshop`.
- `.env` apunta a `DB_CONNECTION=mysql` con `DB_USERNAME=petshop_user` (no root).
- Las migraciones (DDL) se ejecutan como `root`; la app corre con el usuario de menor privilegio.

### 3. Reporte imprimible/exportable (Programación II #4)

**Resuelto** con `barryvdh/laravel-dompdf`:
- `ReportController` (`/reports/sales`) con filtros de rango de fechas, cliente y categoría.
- Endpoint `/reports/sales/pdf` que descarga el reporte en PDF.

### 4. Dos roles de usuarios (Programación II #5)

**Resuelto**:
- Columna `role` en `users` (migración `2026_11_11_000001`), helpers `User::isAdmin()`.
- Middleware `role:admin` (registrado en `bootstrap/app.php`).
- `admin` accede a todo; `vendedor` accede a POS, ventas, clientes y productos, pero no a proveedores, compras, settings ni reportes.
- Seeder de ambos roles (`admin@petshop.com` y `vendedor@petshop.com`).

---

## Resumen

- **Cumplido completo:** 8 de 8 condiciones.
