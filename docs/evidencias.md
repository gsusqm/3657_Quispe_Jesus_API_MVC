# Evidencias de pruebas · KronoPrint API

**Herramienta:** Postman
**URL base:** `http://localhost/3657_Quispe_Jesus_API_MVC/public/api`
**Entorno:** XAMPP · Apache 2.4.58 · PHP 8.2.12 · MariaDB 10.4.32

Cada prueba se ejecutó desde Postman y su captura de solicitud y respuesta se guardó en
`docs/img/postman/`.

## Matriz de pruebas

| # | Método | Endpoint | Caso | HTTP | Captura |
|---|---|---|---|---|---|
| 1 | GET | `/health` | Verificar conexión con la base de datos | `200` | `01-health.png` |
| 2 | GET | `/categorias` | Listar categorías | `200` | `02-categorias-listar.png` |
| 3 | POST | `/categorias` | Crear categoría | `201` | `03-categorias-crear.png` |
| 4 | GET | `/categorias/6` | Consultar categoría por ID | `200` | `04-categorias-consultar.png` |
| 5 | PUT | `/categorias/6` | Actualizar categoría | `200` | `05-categorias-actualizar.png` |
| 6 | DELETE | `/categorias/6` | Eliminar categoría | `200` | `06-categorias-eliminar.png` |
| 7 | GET | `/productos` | Listar productos | `200` | `07-productos-listar.png` |
| 8 | GET | `/clientes` | Listar clientes | `200` | `08-clientes-listar.png` |
| 9 | GET | `/estados-pedido` | Listar estados de pedido | `200` | `09-estados-listar.png` |
| 10 | GET | `/pedidos/1` | Consultar pedido con sus detalles | `200` | `10-pedidos-consultar.png` |
| 11 | GET | `/detalle-pedidos` | Listar detalles de pedido | `200` | `11-detalle-listar.png` |
| 12 | POST | `/clientes` | Correo con formato inválido | `400` | `12-error-correo.png` |
| 13 | POST | `/productos` | Precio negativo | `400` | `13-error-precio.png` |
| 14 | GET | `/pedidos/999999` | Recurso inexistente | `404` | `14-error-404.png` |

## Cobertura

| Módulo | Listar | Consultar | Crear | Actualizar | Eliminar |
|---|---|---|---|---|---|
| Categorías | #2 | #4 | #3 | #5 | #6 |
| Productos | #7 | — | — | — | — |
| Clientes | #8 | — | — | — | — |
| Estados de pedido | #9 | — | — | — | — |
| Pedidos | — | #10 | — | — | — |
| Detalle de pedidos | #11 | — | — | — | — |

El CRUD completo se demuestra sobre el módulo de categorías; los demás módulos se evidencian con su listado o consulta, y todos exponen las cinco operaciones descritas en `docs/API.md`.

## Validaciones comprobadas

- `400` por correo con formato inválido (validación de tipo de dato).
- `400` por precio negativo (validación numérica).
- `404` por identificador inexistente (recurso no encontrado).

No se produjeron respuestas `500` durante las pruebas.
