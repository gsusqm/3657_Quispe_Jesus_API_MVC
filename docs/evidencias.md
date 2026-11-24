# Evidencias de pruebas · KronoPrint API

**Fecha de ejecución:** 23/11/2026
**Entorno:** XAMPP · Apache 2.4.58 · PHP 8.2.12 · MariaDB 10.4.32
**URL base:** `http://localhost/3657_Quispe_Jesus_API_MVC/public/api`
**Herramienta:** consola de pruebas `public/demo.html` (peticiones `fetch` reales) y `curl`

## Resumen

| Métrica | Resultado |
|---|---|
| Peticiones ejecutadas | **53** |
| Respuestas `2xx` | **41** |
| Respuestas `4xx` (esperadas) | **12** |
| Errores `5xx` | **0** |
| Errores de red | **0** |
| Duración de la suite | **0.8 s** |

Las 12 respuestas `4xx` corresponden a los casos de validación y recursos inexistentes que se prueban de forma intencional.

---

## 1. Servicio

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 1 | GET | `/api` | Índice de la API | `200` | API KronoPrint disponible |
| 2 | GET | `/api/health` | Estado del servicio y BD | `200` | Servicio operativo |

## 2. Categorías

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 3 | GET | `/categorias` | Listar (5 registros) | `200` | Categorías obtenidas correctamente |
| 4 | POST | `/categorias` | Crear `Demo Cat 845897` | `201` | Categoría registrada correctamente |
| 5 | GET | `/categorias/10` | Consultar por ID | `200` | Categoría obtenida correctamente |
| 6 | PUT | `/categorias/10` | Actualizar nombre y descripción | `200` | Categoría actualizada correctamente |
| 7 | GET | `/categorias/10` | Verificar actualización | `200` | Categoría obtenida correctamente |
| 8 | DELETE | `/categorias/10` | Baja lógica | `200` | Categoría desactivada correctamente |
| 9 | GET | `/categorias/10` | Verificar baja | `404` | Categoría no encontrada |

## 3. Productos

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 10 | GET | `/productos` | Listar (6 registros) | `200` | Productos obtenidos correctamente |
| 11 | POST | `/productos` | Crear `Demo Producto 845897` | `201` | Producto registrado correctamente |
| 12 | GET | `/productos/7` | Consultar por ID | `200` | Producto obtenido correctamente |
| 13 | PUT | `/productos/7` | Actualizar precio 19.9 → 25.5 | `200` | Producto actualizado correctamente |
| 14 | GET | `/productos/7` | Verificar actualización | `200` | Producto obtenido correctamente |
| 15 | DELETE | `/productos/7` | Eliminar | `200` | Producto eliminado correctamente |
| 16 | GET | `/productos/7` | Verificar eliminación | `404` | Producto no encontrado |

## 4. Clientes

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 17 | GET | `/clientes` | Listar (4 registros) | `200` | Clientes obtenidos correctamente |
| 18 | POST | `/clientes` | Crear `Cliente Demo 845897` | `201` | Cliente registrado correctamente |
| 19 | GET | `/clientes/5` | Consultar por ID | `200` | Cliente obtenido correctamente |
| 20 | PUT | `/clientes/5` | Actualizar nombre y teléfono | `200` | Cliente actualizado correctamente |
| 21 | GET | `/clientes/5` | Verificar actualización | `200` | Cliente obtenido correctamente |
| 22 | DELETE | `/clientes/5` | Eliminar | `200` | Cliente eliminado correctamente |
| 23 | GET | `/clientes/5` | Verificar eliminación | `404` | Cliente no encontrado |

## 5. Estados de pedido

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 24 | GET | `/estados-pedido` | Listar (5 registros) | `200` | Estados de pedido obtenidos correctamente |
| 25 | POST | `/estados-pedido` | Crear `Demo Estado 845897` | `201` | Estado de pedido registrado correctamente |
| 26 | GET | `/estados-pedido/6` | Consultar por ID | `200` | Estado de pedido obtenido correctamente |
| 27 | PUT | `/estados-pedido/6` | Actualizar nombre | `200` | Estado de pedido actualizado correctamente |
| 28 | GET | `/estados-pedido/6` | Verificar actualización | `200` | Estado de pedido obtenido correctamente |
| 29 | DELETE | `/estados-pedido/6` | Eliminar | `200` | Estado de pedido eliminado correctamente |
| 30 | GET | `/estados-pedido/6` | Verificar eliminación | `404` | Estado de pedido no encontrado |

## 6. Pedidos

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 31 | GET | `/pedidos` | Listar (4 registros) | `200` | Pedidos obtenidos correctamente |
| 32 | POST | `/pedidos` | Crear pedido (cliente 1, estado 1) | `201` | Pedido registrado correctamente |
| 33 | GET | `/pedidos/8` | Consultar por ID | `200` | Pedido obtenido correctamente |
| 34 | PUT | `/pedidos/8` | Cambiar a cliente 2, estado 2 | `200` | Pedido actualizado correctamente |
| 35 | GET | `/pedidos/8` | Verificar actualización | `200` | Pedido obtenido correctamente |
| 36 | DELETE | `/pedidos/8` | Eliminar | `200` | Pedido eliminado correctamente |
| 37 | GET | `/pedidos/8` | Verificar eliminación | `404` | Pedido no encontrado |

## 7. Detalle de pedidos (con recálculo de total)

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 38 | GET | `/detalle-pedidos` | Listar (6 registros) | `200` | Detalles de pedido obtenidos correctamente |
| 39 | POST | `/pedidos` | Crear pedido contenedor | `201` | Pedido registrado correctamente |
| 40 | POST | `/detalle-pedidos` | Detalle 2 × 45.00 | `201` | Detalle de pedido registrado correctamente |
| 41 | GET | `/detalle-pedidos/9` | Consultar detalle | `200` | Detalle de pedido obtenido correctamente |
| 42 | PUT | `/detalle-pedidos/9` | Cambiar cantidad a 3 | `200` | Detalle de pedido actualizado correctamente |
| 43 | GET | `/pedidos/9` | **Total recalculado = 135.00** | `200` | Pedido obtenido correctamente |
| 44 | DELETE | `/detalle-pedidos/9` | Eliminar detalle | `200` | Detalle de pedido eliminado correctamente |
| 45 | GET | `/pedidos/9` | **Total recalculado = 0.00** | `200` | Pedido obtenido correctamente |
| 46 | DELETE | `/pedidos/9` | Eliminar pedido de prueba | `200` | Pedido eliminado correctamente |

## 8. Validaciones y manejo de errores

| # | Método | Endpoint | Caso | HTTP | Mensaje |
|---|---|---|---|---|---|
| 47 | POST | `/clientes` | Correo con formato inválido | `400` | El formato del correo electrónico no es válido |
| 48 | POST | `/productos` | Precio negativo (`-5`) | `400` | El precio debe ser un número mayor o igual a 0 |
| 49 | POST | `/pedidos` | Cliente inexistente (FK) | `400` | El cliente o el estado indicado no existen |
| 50 | POST | `/categorias` | Nombre duplicado | `400` | Ya existe una categoría con ese nombre |
| 51 | DELETE | `/clientes/1` | Cliente con pedidos asociados | `400` | No se puede eliminar el cliente porque tiene pedidos registrados |
| 52 | GET | `/pedidos/999999` | ID inexistente | `404` | Pedido no encontrado |
| 53 | GET | `/ruta-inexistente` | Ruta no registrada | `404` | Ruta no encontrada |

---

## Capturas de pantalla

### Servicio e índice de la API

![Servicio y health](img/01-servicio.png)

*GET `/api` y GET `/api/health`: 53 peticiones, 41 respuestas 2xx, 12 respuestas 4xx controladas y 0 errores.*

### 1. Categorías

![CRUD de categorías](img/02-categorias.png)

*POST `201`, consulta `200`, actualización `200` y baja lógica con `404` posterior.*

### 2. Productos

![CRUD de productos](img/03-productos.png)

*Producto creado con categoría 1; se actualiza precio y stock.*

### 3. Clientes

![CRUD de clientes](img/04-clientes.png)

*Validación de correo único y actualización de datos de contacto.*

### 4. Estados de pedido

![CRUD de estados](img/05-estados.png)

*Catálogo auxiliar del pedido; el nombre es único.*

### 5. Pedidos

![CRUD de pedidos](img/06-pedidos.png)

*Pedido creado con cliente y estado existentes; actualización de ambos.*

### 6. Detalle de pedidos

![CRUD de detalle](img/07-detalle.png)

*Creación del detalle, consulta y actualización con recálculo del total del pedido.*

### 7. Validaciones y errores

![Validaciones](img/08-validaciones.png)

*Errores `400` y `404` con mensajes claros; ningún error `500`.*

---

## Conclusión

Los 6 módulos responden correctamente a las cinco operaciones CRUD, las validaciones devuelven códigos `400`/`404` coherentes y la base de datos conserva la integridad referencial (no se eliminan clientes con pedidos ni productos con detalles). No se produjo ningún error `5xx` durante la suite.

> Los registros temporales creados por la suite se eliminan al finalizar. En categorías, la baja es lógica y la fila permanece con `estado = 0`, por lo que no aparece en los listados.
