# Manual de Usuario — Sistema PetShop

> **Sistema de Gestión de Inventario y Punto de Venta**
> **Versión:** 1.1
> **Fecha:** Octubre 2026

---

## Índice

1. [Introducción](#1-introducción)
2. [Requisitos del Sistema](#2-requisitos-del-sistema)
3. [Acceso al Sistema](#3-acceso-al-sistema)
   - 3.1 [Inicio de Sesión](#31-inicio-de-sesión)
   - 3.2 [Registro de Nuevo Usuario](#32-registro-de-nuevo-usuario)
   - 3.3 [Recuperación de Contraseña](#33-recuperación-de-contraseña)
4. [Navegación General](#4-navegación-general)
   - 4.1 [Barra Superior](#41-barra-superior)
   - 4.2 [Dock de Navegación](#42-dock-de-navegación)
   - 4.3 [Barra Lateral](#43-barra-lateral)
   - 4.4 [Atajos de Teclado](#44-atajos-de-teclado)
5. [Dashboard — Panel Principal](#5-dashboard--panel-principal)
6. [Gestión de Productos](#6-gestión-de-productos)
   - 6.1 [Listado de Productos](#61-listado-de-productos)
   - 6.2 [Registrar un Nuevo Producto](#62-registrar-un-nuevo-producto)
   - 6.3 [Editar un Producto](#63-editar-un-producto)
   - 6.4 [Eliminar un Producto](#64-eliminar-un-producto)
7. [Gestión de Proveedores](#7-gestión-de-proveedores)
   - 7.1 [Listado de Proveedores](#71-listado-de-proveedores)
   - 7.2 [Registrar un Nuevo Proveedor](#72-registrar-un-nuevo-proveedor)
   - 7.3 [Editar un Proveedor](#73-editar-un-proveedor)
   - 7.4 [Eliminar un Proveedor](#74-eliminar-un-proveedor)
8. [Gestión de Clientes](#8-gestión-de-clientes)
   - 8.1 [Listado de Clientes](#81-listado-de-clientes)
   - 8.2 [Registrar un Nuevo Cliente](#82-registrar-un-nuevo-cliente)
   - 8.3 [Editar un Cliente](#83-editar-un-cliente)
   - 8.4 [Eliminar un Cliente](#84-eliminar-un-cliente)
9. [Gestión de Compras](#9-gestión-de-compras)
   - 9.1 [Listado de Compras](#91-listado-de-compras)
   - 9.2 [Registrar una Nueva Compra](#92-registrar-una-nueva-compra)
10. [Punto de Venta (POS)](#10-punto-de-venta-pos)
    - 10.1 [Catálogo Rápido](#101-catálogo-rápido)
    - 10.2 [Armar el Ticket](#102-armar-el-ticket)
    - 10.3 [Cobro y Confirmación](#103-cobro-y-confirmación)
11. [Ventas — Historial](#11-ventas--historial)
    - 11.1 [Listado de Ventas](#111-listado-de-ventas)
    - 11.2 [Ver Detalle de una Venta](#112-ver-detalle-de-una-venta)
12. [Configuración del Sistema](#12-configuración-del-sistema)
13. [Perfil de Usuario](#13-perfil-de-usuario)
14. [Solución de Problemas Comunes](#14-solución-de-problemas-comunes)

---

## 1. Introducción

**PetShop** es un sistema de gestión diseñado para administrar las operaciones diarias de una tienda de artículos para mascotas, forraje y jardinería. Con esta herramienta podés:

- Registrar y consultar tu catálogo de productos con sus precios y stock.
- Administrar proveedores y clientes.
- Controlar las compras que le hacés a tus proveedores.
- Procesar ventas desde un **Punto de Venta (POS)** con cobro en efectivo, tarjeta, QR o cuenta corriente.
- Aplicar descuentos automáticos según el nivel de cada cliente.
- Configurar el **IVA** y los descuentos por nivel desde una pantalla de ajustes.
- Ver indicadores clave del negocio en el dashboard (ventas, compras, utilidad y productos sin stock).
- Saber en todo momento cuánto stock tenés de cada producto sin hacer inventario manual.

El sistema funciona via web, así que lo usás desde cualquier computadora con un navegador, ya sea en el local o de forma remota.

---

## 2. Requisitos del Sistema

| Requisito | Detalle |
|-----------|---------|
| **Navegador** | Google Chrome (recomendado), Mozilla Firefox, Microsoft Edge o Safari (versiones actualizadas) |
| **Conexión** | Red local (LAN) del comercio o internet si está configurado acceso remoto |
| **Resolución de pantalla** | Mínimo 1024 × 768 píxeles |
| **Dispositivos opcionales** | Lector de código de barras, impresora de comprobantes |

---

## 3. Acceso al Sistema

### 3.1 Inicio de Sesión

Para ingresar al sistema:

1. Abrí el navegador y entrá a la dirección donde está instalado el sistema (ej: `http://localhost` o la IP del servidor).
2. En la pantalla de bienvenida, hacé clic en **"Log in"** o andá directamente a `/login`.
3. Ingresá tu **correo electrónico** y **contraseña**.
4. Si querés que el sistema recuerde tu sesión, marcá **"Remember me"**.
5. Hacé clic en **"Log in"**.

> **Agregar captura de pantalla: Pantalla de inicio de sesión aquí**

Si los datos son correctos, vas a entrar al **Dashboard** (panel principal).

**Usuario por defecto:** Si es la primera vez que usás el sistema, podés entrar con:
- **Email:** `admin@petshop.com`
- **Contraseña:** `password`

> ⚠️ **Importante:** Cambiá la contraseña apenas entres por primera vez desde tu perfil de usuario.

### 3.2 Registro de Nuevo Usuario

Si el administrador te dio acceso para registrarte:

1. En la pantalla de bienvenida, hacé clic en **"Register"**.
2. Completá los campos:
   - **Name** — Tu nombre completo.
   - **Email** — Tu correo electrónico.
   - **Password** — Una contraseña segura.
   - **Confirm Password** — Repetí la contraseña.
3. Hacé clic en **"Register"**.

> **Agregar captura de pantalla: Pantalla de registro aquí**

Te va a llegar un correo de verificación. Hacé clic en el enlace para activar tu cuenta. Si no lo recibís, podés solicitar que lo reenvíen desde la pantalla de verificación.

### 3.3 Recuperación de Contraseña

Si olvidaste tu contraseña:

1. En la pantalla de inicio de sesión, hacé clic en **"Forgot your password?"**.
2. Ingresá tu correo electrónico.
3. Hacé clic en **"Email Password Reset Link"**.

> **Agregar captura de pantalla: Pantalla de recuperación de contraseña aquí**

Te va a llegar un correo con un enlace para restablecer la contraseña. Seguí las instrucciones.

---

## 4. Navegación General

Una vez que iniciás sesión, el sistema tiene 3 elementos de navegación principales:

### 4.1 Barra Superior

La barra superior se ve en todas las pantallas y te muestra:

- **Indicador de sección:** El nombre de la página donde estás (ej: "Productos", "Punto de Venta", "Dashboard").
- **Botón de cambio de navegación:** Cambia entre el modo **dock** (barra inferior) y **sidebar** (barra lateral).
- **Configuración:** Un engranaje que te lleva a la pantalla de ajustes del sistema (IVA y descuentos).
- **Ayuda** y **notificaciones**.
- **Tu usuario:** Tu nombre y avatar. Haciendo clic podés ir a tu perfil o cerrar sesión.

> **Agregar captura de pantalla: Barra superior aquí**

### 4.2 Dock de Navegación

Por defecto, el sistema muestra un **dock** en la parte inferior de la pantalla (similar al de macOS). Tiene 6 íconos principales:

| Ícono | Sección | Atajo |
|-------|---------|-------|
| 📊 Inicio | Dashboard | `Ctrl + 1` |
| 📦 Productos | Gestión de productos | `Ctrl + 2` |
| 🚚 Proveedores | Gestión de proveedores | `Ctrl + 3` |
| 🛒 Compras | Gestión de compras | `Ctrl + 4` |
| 🏪 Punto de Venta | Terminal POS (registrar ventas) | `Ctrl + 5` |
| 👥 Clientes | Gestión de clientes | `Ctrl + 6` |
| 🚪 Salir | Cerrar sesión | `Ctrl + Q` |

> **Agregar captura de pantalla: Dock de navegación aquí**

La sección activa se marca con un fondo más claro.

### 4.3 Barra Lateral

Si preferís una navegación más tradicional, hacé clic en el botón de cambio en la barra superior para activar la **barra lateral** (sidebar). Está organizada en grupos:

- **Inicio:** Dashboard.
- **Operaciones:** Punto de Venta, Ventas (historial) y Compras.
- **Catálogo:** Productos y Proveedores.
- **Clientes:** Clientes.
- **Cerrar sesión.**

Podés colapsarla para que ocupe menos espacio haciendo clic en el botón de menú (≡).

> **Agregar captura de pantalla: Barra lateral aquí**

### 4.4 Atajos de Teclado

Para moverte más rápido, usá estos atajos:

| Tecla | Acción |
|-------|--------|
| `Ctrl + 1` | Ir al Dashboard |
| `Ctrl + 2` | Ir a Productos |
| `Ctrl + 3` | Ir a Proveedores |
| `Ctrl + 4` | Ir a Compras |
| `Ctrl + 5` | Ir al Punto de Venta |
| `Ctrl + 6` | Ir a Clientes |
| `Ctrl + Q` | Cerrar sesión |

---

## 5. Dashboard — Panel Principal

El dashboard es la primera pantalla que ves al entrar. Te da un resumen rápido del estado del negocio.

> **Agregar captura de pantalla: Dashboard completo aquí**

### Tarjetas de indicadores (KPIs)

Arriba de todo ves 4 tarjetas:

| Indicador | Qué muestra |
|-----------|-------------|
| **Ventas del mes** | Lo que facturaste este mes, con el porcentaje de variación respecto al mes anterior. |
| **Compras del mes** | Lo que invertiste en compras a proveedores este mes, con su variación. |
| **Utilidad del mes** | La diferencia entre ventas y compras del mes, con su variación. |
| **Stock bajo** | La cantidad de productos sin stock disponible (agotados) y un resumen de productos/clientes activos. |

### Gráfico de tendencia

Debajo de las tarjetas hay un gráfico de líneas que muestra **ventas y compras** mes a mes. Arriba del gráfico hay un **selector de rango** con tres opciones:

- **Este mes** (1 mes)
- **Últimos 3 meses**
- **Últimos 12 meses**

Al cambiarlo, el gráfico se actualiza al instante **sin recargar la página**.

> **Agregar captura de pantalla: Gráfico del dashboard con selector de rango aquí**

### Tablas de actividad reciente

Abajo se muestran:

- **Ventas Recientes:** Las últimas ventas realizadas, con cliente, cantidad de productos y monto.
- **Compras Recientes:** Las últimas compras realizadas, con proveedor, productos y costo.

Desde acá podés hacer clic en **"Ver todo"** para ir al listado completo de ventas o compras.

---

## 6. Gestión de Productos

### 6.1 Listado de Productos

Entrá a **Productos** desde el dock o sidebar para ver el catálogo completo.

> **Agregar captura de pantalla: Listado de productos aquí**

Arriba del listado ves:

- **"Añadir producto"** — Botón para cargar un producto nuevo (está **fuera** del campo de búsqueda, así no se confunde con el buscador).
- **Buscador** — Para buscar por nombre o SKU.
- **Filtros** — Para filtrar por categoría.
- **Tarjetas resumen:**
  - **Total productos** — Cuántos productos tenés registrados.
  - **Sin stock** — Cuántos productos están agotados.
  - **Valor inventario** — Suma total del valor de tu stock (precio de compra × cantidad).

La tabla de productos muestra:

| Columna | Descripción |
|---------|-------------|
| **Producto** | Nombre del producto, código SKU y foto (o un ícono si no tiene imagen). |
| **Categoría** | Alimento, Accesorios, Higiene u Otros. |
| **Precios** | Precio de compra y precio de venta. |
| **Stock** | **Con stock** (verde, más de 10 unidades), **Stock bajo** (naranja, entre 1 y 10 unidades), **Agotado** (rojo, 0 unidades). |
| **Acciones** | Ver (ojo), **Editar** (lápiz) y **Eliminar** (papelera). |

> **Agregar captura de pantalla: Fila de producto con stock bajo resaltado aquí**

### 6.2 Registrar un Nuevo Producto

1. En el listado de productos, hacé clic en **"Añadir producto"**.
2. Se abre el formulario de carga.

> **Agregar captura de pantalla: Formulario de registro de producto aquí**

Completá los siguientes campos:

| Campo | Descripción | Obligatorio |
|-------|-------------|:-----------:|
| **Nombre del Producto** | El nombre tal como aparece en la góndola (ej: "Alimento Premium para Perros 15kg"). | ✅ |
| **SKU** | Código único para identificar el producto (ej: "ALI-PRE-001"). No puede repetirse. | ✅ |
| **Categoría** | Seleccioná la categoría del producto del menú desplegable (Alimento, Accesorios, Higiene, Otros). | ✅ |
| **Proveedor** | Seleccioná el proveedor que te vende este producto. Si no está en la lista, primero tenés que [registrarlo](#72-registrar-un-nuevo-proveedor). | ✅ |
| **Costo ($)** | El precio al que le comprás el producto al proveedor. | ✅ |
| **Precio Venta ($)** | El precio al que lo vendés al público. | ✅ |
| **Stock Inicial** | Cuántas unidades tenés en este momento (si ya tenés stock físico). Si es 0, el producto aparece como "Agotado". | |
| **Descripción** | Características, peso, marca, beneficios del producto. | |
| **Imagen** | Hacé clic en **"Subir Media"** para seleccionar una foto del producto (máximo 2MB). | |

3. Hacé clic en **"Guardar"** para confirmar o **"Cancelar"** para volver atrás.

### 6.3 Editar un Producto

1. En el listado, hacé clic en el ícono de **lápiz** (Editar) del producto que querés modificar.
2. Se abre el mismo formulario que en el alta, pero con los datos ya cargados.
3. Modificá los campos que necesites.
4. Hacé clic en **"Guardar"**.

> **Agregar captura de pantalla: Formulario de edición de producto aquí**

### 6.4 Eliminar un Producto

1. En el listado, hacé clic en el ícono de **papelera** (Eliminar) del producto.
2. El sistema te va a pedir confirmación. Hacé clic en **"Aceptar"** para confirmar o **"Cancelar"** para mantenerlo.

> ⚠️ **Importante:** Eliminar un producto borra todos sus datos. Si el producto ya tiene ventas o compras asociadas, el sistema puede impedir su eliminación.

---

## 7. Gestión de Proveedores

### 7.1 Listado de Proveedores

Entrá a **Proveedores** desde la navegación.

> **Agregar captura de pantalla: Listado de proveedores aquí**

La tabla muestra:

| Columna | Descripción |
|---------|-------------|
| **Proveedor** | Nombre del proveedor, correo electrónico y logo (o inicial si no tiene logo). |
| **Contacto** | Nombre de la persona de contacto y teléfono. |
| **Categoría** | Alimento, Accesorios, Higiene u Otros (cada una con un color distinto). |
| **Estado** | **Activo** (punto verde) o **Inactivo** (punto gris). |
| **Acciones** | Ver, Editar y Eliminar. |

### 7.2 Registrar un Nuevo Proveedor

1. Hacé clic en **"Añadir proveedor"**.

> **Agregar captura de pantalla: Formulario de registro de proveedor aquí**

Completá:

| Campo | Descripción |
|-------|-------------|
| **Nombre Empresa** | Razón social o nombre del proveedor. |
| **Contacto** | Nombre de la persona con la que hablás para hacer pedidos. |
| **Categoría** | Alimento, Accesorios, Higiene u Otros. |
| **Teléfono** | Número de contacto del proveedor. |
| **Email** | Correo electrónico. |
| **Dirección** | Dirección del proveedor. |
| **Logo** | Podés subir el logo de la empresa (opcional). |

2. Hacé clic en **"Guardar"**.

### 7.3 Editar un Proveedor

1. Hacé clic en **Editar** (lápiz) en el proveedor que querés modificar.
2. Actualizá los campos necesarios.
3. Hacé clic en **"Guardar"**.

### 7.4 Eliminar un Proveedor

1. Hacé clic en **Eliminar** (papelera).
2. Confirmá la operación.

---

## 8. Gestión de Clientes

### 8.1 Listado de Clientes

Entrá a **Clientes** desde la navegación.

> **Agregar captura de pantalla: Listado de clientes aquí**

La tabla de clientes muestra:

| Columna | Descripción |
|---------|-------------|
| **Cliente** | Nombre del cliente con su código interno (ej: #C-0001). |
| **Contacto** | Correo y teléfono del cliente. |
| **Última compra** | Fecha de la última compra que hizo. |
| **Total gastado** | Cuánto gastó en total en el negocio. |
| **Estado** | **Activo**, **En riesgo** o **Inactivo** según su actividad reciente. |
| **Acciones** | Ver, Editar y Eliminar. |

Además, el listado incluye:

- **Tarjetas de resumen:** Total de clientes, nuevos del mes y cliente destacado.
- **Gráfico de tendencias:** Volumen de ventas de los últimos meses.
- **Distribución de membresías:** Porcentaje de clientes por nivel.

**Niveles de cliente:** El nivel se calcula automáticamente según el total gastado por el cliente:

| Nivel | Total gastado acumulado |
|-------|-------------------------|
| **Platinum** | $10.000 o más |
| **Gold** | $5.000 o más |
| **Silver** | $1.000 o más |
| **Bronze** | Menos de $1.000 |

Cada nivel tiene un **descuento automático** en las ventas (configurable en [Configuración](#12-configuración-del-sistema)).

### 8.2 Registrar un Nuevo Cliente

1. Hacé clic en **"Añadir cliente"** (o **"Add Client"**).

> **Agregar captura de pantalla: Formulario de registro de cliente aquí**

Completá:

| Campo | Descripción |
|-------|-------------|
| **Full Name** | Nombre completo del cliente. |
| **Email Address** | Correo electrónico. |
| **Phone Number** | Teléfono. |
| **Physical Address** | Dirección. |

2. Hacé clic en **"Create Client"** (o **"Guardar"**).

### 8.3 Editar un Cliente

1. Hacé clic en **Editar** en el cliente que querés modificar.
2. Actualizá los datos.
3. Hacé clic en **"Save Changes"**.

### 8.4 Eliminar un Cliente

1. Hacé clic en **Eliminar**.
2. Confirmá la operación.

---

## 9. Gestión de Compras

### 9.1 Listado de Compras

Entrá a **Compras** desde la navegación.

> **Agregar captura de pantalla: Listado de compras aquí**

La tabla muestra:

| Columna | Descripción |
|---------|-------------|
| **ID Transacción** | Número de comprobante interno (ej: #COM-00001). |
| **Proveedor** | Nombre del proveedor al que le compraste. |
| **Fecha** | Cuándo se hizo la compra. |
| **Total** | Suma de todo lo comprado en esa transacción. |
| **Acciones** | Ver, Editar y Eliminar. |

### 9.2 Registrar una Nueva Compra

1. Hacé clic en **"Registrar compra"**.

> **Agregar captura de pantalla: Formulario de registro de compra aquí**

**Paso 1 — Datos generales:**

| Campo | Descripción |
|-------|-------------|
| **Proveedor** | Seleccioná el proveedor al que le estás comprando. |
| **Fecha de Transacción** | La fecha de la compra (por defecto la fecha de hoy). |

**Paso 2 — Productos comprados:**

- Hacé clic en **"Añadir Entrada"** por cada producto diferente que hayas comprado.
- Por cada producto completá:
  - **Selección de Producto:** Elegí el producto del catálogo.
  - **Cant.:** Cuántas unidades compraste.
  - **Costo Unit.:** El precio unitario que te cobró el proveedor.
- El **Subtotal** de cada línea y la **Valuación Total** al pie se calculan automáticamente.

> **Agregar captura de pantalla: Línea de detalle de compra aquí**

**Para sacar un producto de la lista:** Hacé clic en el ícono de papelera en esa línea.

3. Revisá que todo esté correcto.
4. Hacé clic en **"Autorizar Compra"**.

> ✅ La compra se registra y el stock de los productos se actualiza automáticamente (se suman las cantidades compradas).

---

## 10. Punto de Venta (POS)

El **Punto de Venta** es la pantalla principal para registrar ventas al mostrador. Entrá desde el dock (ícono 🏪, `Ctrl + 5`) o desde el sidebar en **Operaciones → Punto de Venta**.

> **Agregar captura de pantalla: Punto de Venta completo aquí**

La pantalla está dividida en dos zonas: el **catálogo rápido** a la izquierda y el **ticket de venta** a la derecha.

### 10.1 Catálogo Rápido

En el lado izquierdo ves la grilla de productos:

- **Buscador:** Escribí un nombre o SKU para filtrar al instante. También funciona con un lector de código de barras (escribí o escaneá el SKU directamente).
- **Pestañas de categoría:** Filtran por categoría. La primera pestaña, **"Más Vendidos"**, muestra primero los productos que más vendés.
- **Grilla de productos:** Cada tarjeta muestra la foto, el nombre, el SKU y el precio. Además te indica el stock disponible:
  - **Agotado** — el producto está deshabilitado y no se puede agregar.
  - **Última unidad** — queda solo 1 en stock.

Para agregar un producto al ticket, hacé **clic en su tarjeta**.

> **Agregar captura de pantalla: Catálogo rápido con producto "Agotado" y "Última unidad" aquí**

### 10.2 Armar el Ticket

En el lado derecho se arma el ticket:

1. **Seleccioná el cliente** en el desplegable (obligatorio). Debajo aparece su **nivel** y el **descuento** que se le aplica (ej: "Gold · 10%").
2. **Agregá productos** desde el catálogo. Por cada uno podés:
   - Sumar o restar cantidad con los botones **+ / −** (no te deja superar el stock disponible).
   - Eliminarlo con el ícono de papelera.
3. Al pie del ticket se actualizan los totales automáticamente:
   - **Neto** — suma de los productos antes de descuentos.
   - **Descuento** — el descuento por nivel del cliente (si corresponde).
   - **IVA discriminado** — la porción de IVA incluida en el precio (por defecto 21%).
   - **Total a pagar**.

> **Agregar captura de pantalla: Ticket de venta con items y totales aquí**

### 10.3 Cobro y Confirmación

Debajo de los totales elegís el **método de pago**:

| Método | Descripción |
|--------|-------------|
| **Efectivo** | Ingresás cuánto te paga el cliente y el sistema calcula el **vuelto**. |
| **Tarjeta** | Pago con tarjeta (débito o crédito). |
| **QR / Transferencia** | Pago por transferencia o QR. |
| **Cuenta Corriente** | Se anota como pendiente de cobro (para clientes con cuenta). |

Si elegís **Efectivo**, se abre el campo **"Paga con…"**: ingresá el monto recibido y vas a ver el **vuelto** a devolver. Si el monto es menor al total, el sistema te avisa **"Pago insuficiente"** y no te deja confirmar.

Para finalizar:

- Hacé clic en **"Confirmar y Facturar"** o presioná **`Enter`**.
- Para cancelar el ticket, presioná **`Escape`** o hacé clic en **"Cancelar"**.

> **Agregar captura de pantalla: Selección de método de pago y vuelto aquí**

> ✅ El sistema valida el stock antes de guardar. Si hay stock suficiente, la venta se registra, el stock se descuenta automáticamente, se aplica el descuento por nivel y se discrimina el IVA.

---

## 11. Ventas — Historial

La sección **Ventas** (historial) es donde consultás las ventas ya realizadas. La nueva venta se registra desde el [Punto de Venta](#10-punto-de-venta-pos).

### 11.1 Listado de Ventas

Entrá a **Ventas** desde el sidebar (Operaciones → Ventas).

> **Agregar captura de pantalla: Listado de ventas aquí**

La tabla muestra:

| Columna | Descripción |
|---------|-------------|
| **ID Transacción** | Número de comprobante interno (ej: #VTA-00001). |
| **Cliente** | Nombre del cliente que compró (o "Consumidor Final"). |
| **Fecha** | Cuándo se hizo la venta. |
| **Ingreso** | Monto total de la venta. |
| **Acciones** | Ver (ojo), Editar (lápiz) y Eliminar (papelera). |

Arriba del listado está el botón **"Registrar venta"**, que te lleva al Punto de Venta.

### 11.2 Ver Detalle de una Venta

1. En el listado de ventas, hacé clic en el ícono de **ojo** de la venta que querés consultar.

> **Agregar captura de pantalla: Detalle de venta (comprobante) aquí**

El comprobante muestra:

- **Cliente** y su **nivel**.
- **Total** de la venta y su **estado** (Cobrada o Pendiente de pago).
- El detalle de cada producto vendido (producto, cantidad, precio unitario y subtotal).
- Los **totales**: Neto, Descuento, IVA discriminado y Total.
- El **pago**: método de pago, monto pagado y vuelto (si corresponde).

| Columna | Descripción |
|---------|-------------|
| **Producto** | Nombre del producto. |
| **Cant** | Unidades vendidas. |
| **P. Unit** | Precio de venta unitario. |
| **Subtotal** | Total por ese producto (precio × cantidad). |

---

## 12. Configuración del Sistema

Desde la barra superior, hacé clic en el ícono de **engranaje** (Configuración) para abrir los ajustes del sistema.

> **Agregar captura de pantalla: Pantalla de configuración aquí**

Acá podés definir:

### Impuestos

- **IVA (%):** El porcentaje de IVA incluido en los precios. Se usa para discriminar la porción de IVA en cada comprobante (por defecto **21%**).

> ℹ️ **Importante:** Los precios de venta ya incluyen IVA. Este valor solo define cuánto se discrimina como IVA en el comprobante.

### Descuentos por nivel de cliente

El descuento automático que se aplica en el Punto de Venta según el nivel del cliente:

| Nivel | Descuento por defecto |
|-------|:---------------------:|
| **Bronze** | 0% |
| **Silver** | 5% |
| **Gold** | 10% |
| **Platinum** | 15% |

Hacé clic en **"Guardar"** para aplicar los cambios. Los nuevos valores se usan en las próximas ventas.

---

## 13. Perfil de Usuario

Desde la barra superior, hacé clic en tu nombre/avatar y seleccioná **"Profile"** para ir a tu perfil.

> **Agregar captura de pantalla: Perfil de usuario aquí**

### Información de perfil

Podés actualizar:

- **Name** — Tu nombre.
- **Email** — Tu correo electrónico.

Si cambiás el email, te va a pedir que lo verifiques de nuevo.

Hacé clic en **"Save"** para guardar los cambios.

### Cambiar contraseña

1. En la sección **"Update Password"**, ingresá:
   - **Current Password** — Tu contraseña actual.
   - **New Password** — La nueva contraseña.
   - **Confirm Password** — Repetí la nueva contraseña.
2. Hacé clic en **"Save"**.

### Eliminar cuenta

En la sección **"Delete Account"** podés eliminar tu usuario. **Esta acción no se puede deshacer.**

1. Hacé clic en **"Delete Account"**.
2. En la ventana de confirmación, ingresá tu contraseña.
3. Hacé clic en **"Delete Account"** para confirmar.

---

## 14. Solución de Problemas Comunes

### No puedo iniciar sesión

**Posibles causas y soluciones:**

| Problema | Solución |
|----------|----------|
| Olvidé mi contraseña | Usá la opción **"Forgot your password?"** en la pantalla de login. |
| El usuario está bloqueado | Esperá unos minutos e intentá de nuevo (hay un límite de 5 intentos). |
| No verificaron mi email | Revisá tu bandeja de entrada y hacé clic en el enlace de verificación. |

### El sistema me dice "Stock insuficiente" al vender

El producto no tiene la cantidad suficiente en stock. Posibles soluciones:

1. **Registrá una compra** de ese producto para aumentar el stock.
2. **Vendé una cantidad menor** a la disponible.
3. Si el stock está mal, revisá que todas las compras y ventas de ese producto estén bien registradas.

### No encuentro un producto en el listado

1. Usá el campo de **búsqueda** en la pantalla de productos o en el catálogo del Punto de Venta.
2. Revisá si los filtros están ocultando algunos resultados.
3. Si el producto no existe, registralo como nuevo.

### No puedo confirmar la venta en el Punto de Venta

El botón **"Confirmar y Facturar"** se habilita solo cuando:

1. Seleccionaste un **cliente**.
2. El ticket tiene al menos un **producto**.
3. Elegiste un **método de pago**.
4. Si pagás en efectivo, ingresaste un monto **igual o mayor** al total.

### El descuento no se aplica como esperaba

Revisá el **nivel del cliente** en la sección Clientes y los **descuentos por nivel** en [Configuración](#12-configuración-del-sistema). Recordá que el nivel se calcula automáticamente según el total gastado.

### Necesito ayuda

Si tenés algún problema que no está cubierto acá, contactá al administrador del sistema.

---

> **Fin del manual de usuario — PetShop v1.1**
