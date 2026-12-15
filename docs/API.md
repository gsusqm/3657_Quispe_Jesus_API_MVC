# Documentación de la API · KronoPrint

**URL base local:** `http://localhost/3657_Quispe_Jesus_API_MVC/public/api`

Todas las peticiones y respuestas usan `Content-Type: application/json; charset=utf-8`.

## Convenciones de respuesta

| Campo | Tipo | Descripción |
|---|---|---|
| `success` | boolean | `true` si la operación se completó |
| `message` | string | Mensaje legible en español |
| `data` | object \| array \| null | Datos solicitados o identificador creado |

> Los campos `DECIMAL` (`precio`, `total`, `precio_unitario`, `subtotal`) se devuelven como **string** (`"45.00"`), comportamiento por defecto de PDO para preservar la precisión. Los enteros (`stock`, `cantidad`, `id_*`) se devuelven como número.

## Índice de endpoints

| # | Método | Ruta | Descripción |
|---|---|---|---|
| 1 | GET | `/` | Información general de la API |
| 2 | GET | `/health` | Estado del servicio y de la BD |
| 3 | GET | `/categorias` | Listar categorías activas |
| 4 | GET | `/categorias/{id}` | Consultar categoría |
| 5 | POST | `/categorias` | Crear categoría |
| 6 | PUT | `/categorias/{id}` | Actualizar categoría |
| 7 | DELETE | `/categorias/{id}` | Baja lógica de categoría |
| 8 | GET | `/productos` | Listar productos |
| 9 | GET | `/productos/{id}` | Consultar producto |
| 10 | POST | `/productos` | Crear producto |
| 11 | PUT | `/productos/{id}` | Actualizar producto |
| 12 | DELETE | `/productos/{id}` | Baja lógica de producto |
| 13 | GET | `/clientes` | Listar clientes |
| 14 | GET | `/clientes/{id}` | Consultar cliente |
| 15 | POST | `/clientes` | Crear cliente |
| 16 | PUT | `/clientes/{id}` | Actualizar cliente |
| 17 | DELETE | `/clientes/{id}` | Eliminar cliente |
| 18 | GET | `/estados-pedido` | Listar estados |
| 19 | GET | `/estados-pedido/{id}` | Consultar estado |
| 20 | POST | `/estados-pedido` | Crear estado |
| 21 | PUT | `/estados-pedido/{id}` | Actualizar estado |
| 22 | DELETE | `/estados-pedido/{id}` | Eliminar estado |
| 23 | GET | `/pedidos` | Listar pedidos |
| 24 | GET | `/pedidos/{id}` | Consultar pedido con sus detalles |
| 25 | POST | `/pedidos` | Crear pedido |
| 26 | PUT | `/pedidos/{id}` | Actualizar pedido |
| 27 | DELETE | `/pedidos/{id}` | Eliminar pedido |
| 28 | GET | `/detalle-pedidos` | Listar detalles |
| 29 | GET | `/detalle-pedidos/{id}` | Consultar detalle |
| 30 | POST | `/detalle-pedidos` | Crear detalle |
| 31 | PUT | `/detalle-pedidos/{id}` | Actualizar detalle |
| 32 | DELETE | `/detalle-pedidos/{id}` | Eliminar detalle |

---

## Servicio

### GET `/`

```json
{
  "success": true,
  "message": "API KronoPrint disponible",
  "data": {
    "nombre": "KronoPrint API",
    "version": "1.0.0",
    "descripcion": "API REST con arquitectura MVC para la gestión administrativa de KronoPrint",
    "base_url": "/api",
    "modulos": {
      "categorias": "/api/categorias",
      "productos": "/api/productos",
      "clientes": "/api/clientes",
      "estados_pedido": "/api/estados-pedido",
      "pedidos": "/api/pedidos",
      "detalle_pedido": "/api/detalle-pedidos"
    },
    "documentacion": "docs/API.md"
  }
}
```

### GET `/health`

```json
{
  "success": true,
  "message": "Servicio operativo",
  "data": {
    "estado": "ok",
    "base_datos": "conectada",
    "php": "8.2.12",
    "fecha": "2026-11-23T21:40:12-05:00"
  }
}
```

---

## 1. Categorías

Tabla `categorias`. La eliminación es **lógica**: cambia `estado` a `0`; los listados y consultas solo devuelven registros con `estado = 1`.

### GET `/categorias` · `200`

```json
{
  "success": true,
  "message": "Categorías obtenidas correctamente",
  "data": [
    { "id_categoria": 1, "nombre": "Polos Hombre", "descripcion": "Polos 100% algodón reactivo para hombre", "estado": 1 },
    { "id_categoria": 2, "nombre": "Polos Mujer", "descripcion": "Polos corte princesa y oversize para mujer", "estado": 1 }
  ]
}
```

### GET `/categorias/{id}` · `200` / `404`

```json
{
  "success": true,
  "message": "Categoría obtenida correctamente",
  "data": { "id_categoria": 1, "nombre": "Polos Hombre", "descripcion": "Polos 100% algodón reactivo para hombre", "estado": 1 }
}
```

### POST `/categorias` · `201` / `400`

Cuerpo:

```json
{ "nombre": "Gorras", "descripcion": "Gorras sublimadas" }
```

| Campo | Obligatorio | Validación |
|---|---|---|
| `nombre` | Sí | No vacío, máximo 50 caracteres, único |
| `descripcion` | No | Máximo 200 caracteres |

Respuesta:

```json
{ "success": true, "message": "Categoría registrada correctamente", "data": { "id_categoria": 6 } }
```

Errores: `400` si falta `nombre`, si está duplicado o si supera la longitud de la columna.

### PUT `/categorias/{id}` · `200` / `400` / `404`

Mismo cuerpo que el `POST`. Devuelve `data: null` y el mensaje `Categoría actualizada correctamente`.

### DELETE `/categorias/{id}` · `200` / `404`

```json
{ "success": true, "message": "Categoría desactivada correctamente", "data": null }
```

Un `GET` posterior sobre el mismo `id` devuelve `404`.

---

## 2. Productos

Tabla `productos`, con FK a `categorias`. Los listados incluyen el nombre de la categoría.

### GET `/productos` · `200`

```json
{
  "success": true,
  "message": "Productos obtenidos correctamente",
  "data": [
    {
      "id_producto": 1,
      "id_categoria": 1,
      "categoria": "Polos Hombre",
      "nombre": "Polo Clásico Blanco",
      "descripcion": "Polo cuello redondo ideal para DTF",
      "precio": "45.00",
      "stock": 100
    }
  ]
}
```

### POST `/productos` · `201` / `400`

```json
{
  "id_categoria": 1,
  "nombre": "Polo Manga Larga",
  "descripcion": "Polo algodón peinado",
  "precio": 55.5,
  "stock": 40
}
```

| Campo | Obligatorio | Validación |
|---|---|---|
| `id_categoria` | Sí | Debe existir en `categorias` |
| `nombre` | Sí | No vacío, máximo 100 caracteres |
| `descripcion` | No | Texto libre |
| `precio` | Sí | Numérico y `>= 0` |
| `stock` | No | Entero `>= 0` (por defecto `0`) |

Respuesta: `201` con `{ "id_producto": 7 }`.

Errores: `400` si la categoría no existe (FK), si el precio es negativo o si falta un campo obligatorio.

### PUT `/productos/{id}` · `200`

Mismo cuerpo que el `POST`; requiere todos los campos obligatorios.

### DELETE `/productos/{id}` · `200` / `404`

La eliminación es **lógica**: el producto pasa a `estado = 0` y deja de aparecer en los listados y consultas, pero se conserva para no romper las referencias en `detalle_pedidos`.

```json
{ "success": true, "message": "Producto desactivado correctamente", "data": null }
```

---

## 3. Clientes

Tabla `clientes`. El correo es único.

### GET `/clientes` · `200`

```json
{
  "success": true,
  "message": "Clientes obtenidos correctamente",
  "data": [
    {
      "id_cliente": 1,
      "nombre_completo": "Juan Pérez",
      "telefono": "987654321",
      "correo": "juan.perez@empresa.com",
      "fecha_registro": "2026-11-22 23:42:25"
    }
  ]
}
```

### POST `/clientes` · `201` / `400`

```json
{ "nombre_completo": "Lucía Torres", "telefono": "987111222", "correo": "lucia.torres@correo.pe" }
```

| Campo | Obligatorio | Validación |
|---|---|---|
| `nombre_completo` | Sí | No vacío, máximo 100 caracteres |
| `telefono` | No | Máximo 20 caracteres |
| `correo` | Sí | Formato válido y único |

Errores: `400` por correo inválido o ya registrado.

### DELETE `/clientes/{id}` · `400` si tiene pedidos

```
No se puede eliminar el cliente porque tiene pedidos registrados
```

---

## 4. Estados de pedido

Tabla `estados_pedido`. El nombre es único.

### GET `/estados-pedido` · `200`

```json
{
  "success": true,
  "message": "Estados de pedido obtenidos correctamente",
  "data": [
    { "id_estado": 1, "nombre_estado": "Pendiente de Pago" },
    { "id_estado": 2, "nombre_estado": "En Producción" },
    { "id_estado": 3, "nombre_estado": "Listo para Entrega" },
    { "id_estado": 4, "nombre_estado": "Entregado" },
    { "id_estado": 5, "nombre_estado": "Cancelado" }
  ]
}
```

### POST `/estados-pedido` · `201` / `400`

```json
{ "nombre_estado": "En Reparto" }
```

| Campo | Obligatorio | Validación |
|---|---|---|
| `nombre_estado` | Sí | No vacío, máximo 30 caracteres, único |

### DELETE `/estados-pedido/{id}` · `400` si está asignado a pedidos

```
No se puede eliminar el estado porque está asignado a uno o más pedidos
```

---

## 5. Pedidos

Tabla `pedidos`, con FK a `clientes` y `estados_pedido`.

### GET `/pedidos` · `200`

```json
{
  "success": true,
  "message": "Pedidos obtenidos correctamente",
  "data": [
    {
      "id_pedido": 1,
      "id_cliente": 1,
      "cliente": "Juan Pérez",
      "id_estado": 2,
      "estado": "En Producción",
      "fecha_pedido": "2026-11-22 23:42:25",
      "total": "210.00"
    }
  ]
}
```

### GET `/pedidos/{id}` · `200`

Además de la cabecera, incluye el arreglo `detalles`:

```json
{
  "success": true,
  "message": "Pedido obtenido correctamente",
  "data": {
    "id_pedido": 1,
    "id_cliente": 1,
    "cliente": "Juan Pérez",
    "id_estado": 2,
    "estado": "En Producción",
    "fecha_pedido": "2026-11-22 23:42:25",
    "total": "210.00",
    "detalles": [
      { "id_detalle": 1, "id_producto": 1, "producto": "Polo Clásico Blanco", "cantidad": 4, "precio_unitario": "45.00", "subtotal": "180.00" },
      { "id_detalle": 5, "id_producto": 5, "producto": "Taza Blanca 11oz", "cantidad": 2, "precio_unitario": "15.00", "subtotal": "30.00" }
    ]
  }
}
```

### POST `/pedidos` · `201` / `400`

```json
{ "id_cliente": 1, "id_estado": 1 }
```

| Campo | Obligatorio | Validación |
|---|---|---|
| `id_cliente` | Sí | Debe existir en `clientes` |
| `id_estado` | Sí | Debe existir en `estados_pedido` |
| `total` | No | Numérico `>= 0`; por defecto `0.00` |

Errores: `400` con `El cliente o el estado indicado no existen`.

### PUT `/pedidos/{id}` · `200`

Permite cambiar cliente y estado:

```json
{ "id_cliente": 2, "id_estado": 2 }
```

El `total` **no se envía**: se recalcula automáticamente a partir de la suma de los detalles del pedido.

### DELETE `/pedidos/{id}` · `200`

Elimina el pedido y, por `ON DELETE CASCADE`, sus detalles.

---

## 6. Detalle de pedidos

Tabla `detalle_pedidos`. `subtotal` es una columna generada (`cantidad * precio_unitario`) y no se inserta manualmente.

### GET `/detalle-pedidos` · `200`

```json
{
  "success": true,
  "message": "Detalles de pedido obtenidos correctamente",
  "data": [
    {
      "id_detalle": 1,
      "id_pedido": 1,
      "id_producto": 1,
      "producto": "Polo Clásico Blanco",
      "cantidad": 4,
      "precio_unitario": "45.00",
      "subtotal": "180.00"
    }
  ]
}
```

### POST `/detalle-pedidos` · `201` / `400`

```json
{ "id_pedido": 1, "id_producto": 1, "cantidad": 2, "precio_unitario": 45 }
```

| Campo | Obligatorio | Validación |
|---|---|---|
| `id_pedido` | Sí | Debe existir en `pedidos` |
| `id_producto` | Sí | Debe existir en `productos` |
| `cantidad` | Sí | Entero `> 0` |
| `precio_unitario` | Sí | Numérico `>= 0` |

Respuesta: `201` con `{ "id_detalle": 7 }`. El total del pedido se actualiza.

### PUT `/detalle-pedidos/{id}` · `200`

Mismo cuerpo. Si cambia `id_pedido`, se recalculan los totales del pedido anterior y del nuevo.

### DELETE `/detalle-pedidos/{id}` · `200`

Elimina el detalle y recalcula el total del pedido afectado.

---

## Errores transversales

| Situación | Código | Cuerpo |
|---|---|---|
| Ruta inexistente | `404` | `{ "success": false, "message": "Ruta no encontrada" }` |
| `id` no numérico | `404` | `{ "success": false, "message": "Ruta no encontrada" }` |
| Recurso inexistente | `404` | `{ "success": false, "message": "<Recurso> no encontrado" }` |
| Campo obligatorio ausente | `400` | `{ "success": false, "message": "El campo <x> es obligatorio" }` |
| Tipo inválido | `400` | `{ "success": false, "message": "<campo> debe ser un número ..." }` |
| Duplicado (UNIQUE) | `400` | `{ "success": false, "message": "Ya existe ..." }` |
| FK inexistente | `400` | `{ "success": false, "message": "El ... indicado no existe" }` |
| Borrado con dependencias | `400` | `{ "success": false, "message": "No se puede eliminar ..." }` |
| Fallo de conexión | `500` | `{ "success": false, "message": "Error interno de conexión a la base de datos" }` |

Los mensajes `500` son genéricos a propósito: no exponen credenciales, rutas ni trazas SQL.
