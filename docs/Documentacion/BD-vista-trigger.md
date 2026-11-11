# Vista y Trigger en la Base de Datos

> Documentación de diseño para defender en el examen final (tercer año).
> Condición: **Base de Datos II — #3**.

---

## Resumen

La base de datos incorpora una **VISTA** de resumen de stock y **TRIGGERs** de auditoría de
movimientos. El DDL está escrito en un dialecto SQL compartido que funciona de forma idéntica
en **SQLite** (entorno de tests) y en **MySQL/MariaDB** (producción).

Implementación en la migración:
`database/migrations/2026_11_11_000002_create_stock_summary_view_and_triggers.php`

---

## 1. Vista: `product_stock_summary`

**Qué hace:** consolida en una sola consulta el stock neto de cada producto, combinando
`products`, `purchase_details` y `sale_details`.

**Por qué:** evita recalcular el stock en PHP en cada pantalla; la vista expone una fuente
única y legible para reportes y consultas.

**Columnas:**

| Columna            | Descripción                                              |
|--------------------|----------------------------------------------------------|
| `product_id`       | Identificador del producto                                |
| `name`             | Nombre del producto                                       |
| `initial_stock`    | Stock inicial definido en el alta del producto            |
| `purchased_quantity` | Unidades compradas (suma de `purchase_details`)        |
| `sold_quantity`    | Unidades vendidas (suma de `sale_details`)                |
| `stock`            | `initial_stock + purchased_quantity - sold_quantity`      |

**Fórmula de stock:**

```
stock = initial_stock + SUM(purchase_details.quantity) - SUM(sale_details.quantity)
```

---

## 2. Trigger de auditoría: `stock_movements`

**Qué hace:** cada vez que se inserta un detalle de compra o de venta, un trigger registra
automáticamente una fila en la tabla de auditoría `stock_movements`.

**Por qué:** deja una traza histórica de cada movimiento que afecta el stock, sin que la
aplicación tenga que escribirlo a mano. Es un ejemplo claro de lógica delegada al motor de BD.

### Triggers definidos

| Trigger                              | Evento                          | Movimiento registrado |
|--------------------------------------|---------------------------------|------------------------|
| `trg_purchase_details_after_insert`  | `AFTER INSERT ON purchase_details` | `type='purchase'`, `quantity = +NEW.quantity` |
| `trg_sale_details_after_insert`      | `AFTER INSERT ON sale_details`     | `type='sale'`, `quantity = -NEW.quantity` |

### Estructura de `stock_movements`

| Columna        | Tipo       | Descripción                                          |
|----------------|------------|------------------------------------------------------|
| `id`           | PK         | Identificador                                        |
| `product_id`   | FK → products | Producto afectado                                  |
| `type`         | string     | `purchase` o `sale`                                   |
| `quantity`     | integer    | Firmado: positivo para compra, negativo para venta   |
| `reference_id` | bigint     | Id del detalle de origen (`purchase_details.id` / `sale_details.id`) |
| `created_at`   | timestamp  | Fecha del movimiento                                  |

### Cuándo se dispara

- Al **registrar una compra** (`PurchaseController@store` inserta en `purchase_details`).
- Al **registrar una venta** (`SaleController@store` / POS inserta en `sale_details`).

El trigger se ejecuta automáticamente dentro de la misma transacción; si la transacción
hace rollback, el movimiento de auditoría también se revierte (consistencia garantizada).

---

## 3. Extensión posible (mencionar en el examen)

Se pueden agregar triggers análogos `AFTER DELETE`/`AFTER UPDATE` sobre `sale_details` y
`purchase_details` para reflejar reversiones (p. ej. al eliminar una venta) y mantener la
auditoría totalmente simétrica.

---

## 4. Verificación

Tests que cubren la vista y los triggers:
`tests/Feature/StockViewTriggerTest.php`

```bash
php artisan test --filter=StockViewTriggerTest
```
