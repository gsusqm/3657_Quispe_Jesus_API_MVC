# KronoPrint API · Arquitectura MVC

API REST desarrollada en **PHP 8.2** con **arquitectura MVC**, conexión a **MySQL/MariaDB** mediante **PDO** y respuestas en **JSON**. Implementa los **6 módulos CRUD** (30 endpoints) del modelo de datos de KronoPrint, sistema administrativo de una imprenta de sublimación y DTF. Incluye además una **interfaz web** con login por sesión y dashboard administrativo que consume la API (Escenario B).

**Curso:** Programación Web Básica (2026-20) · **NRC:** 3657 · **Estudiante:** Jesus Quispe Mallma

---

## 1. Características

- Separación estricta de responsabilidades: **Modelos**, **Controladores**, **Rutas**, **Core** y **Configuración**.
- **30 endpoints** REST: `GET`, `GET /{id}`, `POST`, `PUT` y `DELETE` por cada una de las 6 tablas principales.
- Conexión PDO con consultas preparadas y parámetros vinculados (previene inyección SQL).
- Validación de campos obligatorios, tipos numéricos y formato de correo.
- Códigos HTTP coherentes: `200`, `201`, `400`, `404`, `500`.
- Manejo de errores de integridad referencial (FK, duplicados) con mensajes en español.
- Respuestas JSON homogéneas (`success`, `message`, `data`).
- CORS habilitado y soporte de preflight `OPTIONS`.
- Credenciales fuera del repositorio mediante variables de entorno (`.env`).
- Recálculo automático del total del pedido al crear, editar o eliminar detalles.
- Colección Postman con las solicitudes de prueba incluidas.
- **Interfaz web**: portada, login con sesión, dashboard con métricas reales y CRUD de productos desde el navegador.

---

## 2. Tecnologías

| Componente | Versión |
|---|---|
| PHP | 8.2 |
| MySQL / MariaDB | 8.0 / 10.4 |
| Apache (XAMPP) | 2.4 con `mod_rewrite` |
| Composer | 2.x (solo autoload PSR-4) |
| PDO | Extensión `pdo_mysql` |

---

## 3. Estructura del proyecto

```
3657_Quispe_Jesus_API_MVC/
├── app/
│   ├── Controllers/          # Procesan la petición y construyen la respuesta
│   │   ├── AuthController.php       # Login / logout (sesión)
│   │   ├── CategoriaController.php
│   │   ├── ClienteController.php
│   │   ├── DetallePedidoController.php
│   │   ├── EstadoPedidoController.php
│   │   ├── PedidoController.php
│   │   ├── ProductoController.php
│   │   └── ViewController.php       # Renderiza las vistas
│   ├── Models/               # Consultas SQL y acceso a datos
│   │   ├── Categoria.php
│   │   ├── Cliente.php
│   │   ├── DetallePedido.php
│   │   ├── EstadoPedido.php
│   │   ├── Pedido.php
│   │   ├── Producto.php
│   │   └── Usuario.php              # Validación del login
│   ├── Views/                # Vistas PHP (Escenario B)
│   │   ├── admin/            # dashboard.php · productos.php · categorias.php · en-construccion.php
│   │   ├── auth/             # login.php
│   │   ├── home/             # index.php (portada)
│   │   ├── layouts/          # admin.php · auth.php · landing.php
│   │   └── partials/         # admin-header.php · admin-sidebar.php
│   └── Middleware/
│       ├── AuthMiddleware.php       # Protege /admin
│       └── CorsMiddleware.php
├── config/
│   └── Database.php          # Conexión PDO con datos desde .env
├── core/
│   ├── Request.php           # Lectura del cuerpo JSON
│   ├── Response.php          # Respuestas JSON estandarizadas
│   └── Router.php            # Registro y despacho de rutas
├── routes/
│   ├── api.php               # 30 endpoints REST
│   └── web.php               # Rutas de vistas y sesión
├── database/
│   └── kronoprint_db.sql     # Script de creación + datos + SP + usuarios
├── docs/
│   ├── API.md                # Contrato de los endpoints
│   └── GUION_VIDEO.md        # Guion de sustentación
├── postman/
│   └── KronoPrint_API.postman_collection.json
├── public/
│   ├── assets/               # CSS y JS del panel
│   ├── .htaccess             # Reescribe todas las peticiones a index.php
│   └── index.php             # Punto de entrada de la aplicación
├── .env.example
├── .gitignore
├── composer.json
└── composer.lock
```

### Flujo de una petición

```
Cliente (Postman / navegador)
        │  HTTP + JSON
        ▼
public/.htaccess ──► public/index.php  (CORS + conexión PDO + Router)
        │
        ▼
routes/api.php  ──► Router::dispatch() ──► Controlador
                                              │
                                              ▼
                                            Modelo (PDO)
                                              │
                                              ▼
                                          MySQL: kronoprint_db
                                              │
                                              ▼
                                    Response::success() / error()
                                              │
                                              ▼
                                        JSON + código HTTP
```

---

## 4. Requisitos

- XAMPP con **Apache**, **PHP 8.1+** y **MySQL/MariaDB** iniciados.
- `mod_rewrite` habilitado en Apache.
- Composer (opcional si se conserva la carpeta `vendor/`).

---

## 5. Instalación

1. **Ubicar el proyecto** en el directorio web de XAMPP:
   ```
   E:\XAMP\htdocs\3657_Quispe_Jesus_API_MVC
   ```

2. **Crear la base de datos** importando el script:
   ```bash
   mysql -u root -p < database/kronoprint_db.sql
   ```
   O desde SQLyog: *Database → Import → Execute SQL Script*.

3. **Configurar las credenciales**. Copiar `.env.example` a `.env` y ajustar:
   ```ini
   DB_HOST=localhost
   DB_NAME=kronoprint_db
   DB_USER=root
   DB_PASS=
   ```

4. **Generar el autoloader** (si no existe `vendor/`):
   ```bash
   composer install
   ```

5. **Verificar** que Apache y MySQL estén activos y abrir:
   ```
   http://localhost/3657_Quispe_Jesus_API_MVC/public/api/health
   ```

---

## 6. Endpoints

URL base: `http://localhost/3657_Quispe_Jesus_API_MVC/public/api`

| Módulo | Recurso | Operaciones |
|---|---|---|
| Categorías | `/categorias` | `GET`, `GET /{id}`, `POST`, `PUT /{id}`, `DELETE /{id}` |
| Productos | `/productos` | `GET`, `GET /{id}`, `POST`, `PUT /{id}`, `DELETE /{id}` |
| Clientes | `/clientes` | `GET`, `GET /{id}`, `POST`, `PUT /{id}`, `DELETE /{id}` |
| Estados de pedido | `/estados-pedido` | `GET`, `GET /{id}`, `POST`, `PUT /{id}`, `DELETE /{id}` |
| Pedidos | `/pedidos` | `GET`, `GET /{id}`, `POST`, `PUT /{id}`, `DELETE /{id}` |
| Detalle de pedidos | `/detalle-pedidos` | `GET`, `GET /{id}`, `POST`, `PUT /{id}`, `DELETE /{id}` |

Además:

| Endpoint | Descripción |
|---|---|
| `GET /api` | Índice de la API y módulos disponibles |
| `GET /api/health` | Estado del servicio y de la conexión a la base de datos |

El detalle de cada endpoint (cuerpo, parámetros, respuestas y ejemplos) está en **[docs/API.md](docs/API.md)**.

### Formato de respuesta

```json
{
  "success": true,
  "message": "Productos obtenidos correctamente",
  "data": [ ]
}
```

```json
{
  "success": false,
  "message": "Producto no encontrado"
}
```

### Códigos HTTP utilizados

| Código | Uso |
|---|---|
| `200` | Consulta, actualización o eliminación correcta |
| `201` | Recurso creado correctamente |
| `400` | Datos inválidos, campos obligatorios ausentes, duplicados o FK inexistente |
| `404` | Recurso o ruta no encontrada |
| `500` | Error interno o de conexión con la base de datos |

---

## 7. Interfaz web (panel administrativo)

Interfaz basada en el template del curso, adaptada a KronoPrint. Las vistas están en `app/Views` y consumen la misma API REST.

| Ruta | Método | Descripción | Acceso |
|---|---|---|---|
| `/` | GET | Portada pública | Público |
| `/login` | GET / POST | Formulario y validación de credenciales | Público |
| `/logout` | POST | Cierre de sesión (con token CSRF) | Sesión |
| `/admin` | GET | Dashboard con métricas reales de la API | Protegido |
| `/admin/productos` | GET | CRUD de productos desde el navegador | Protegido |
| `/admin/categorias` | GET | CRUD de categorías desde el navegador | Protegido |
| `/admin/clientes` | GET | Vista "En desarrollo" del módulo | Protegido |
| `/admin/estados-pedido` | GET | Vista "En desarrollo" del módulo | Protegido |
| `/admin/pedidos` | GET | Vista "En desarrollo" del módulo | Protegido |
| `/admin/detalle-pedidos` | GET | Vista "En desarrollo" del módulo | Protegido |

**Usuario de demostración:** `admin@kronoprint.pe` / `KronoPrint2026` (contraseña guardada como hash bcrypt en la tabla `usuarios`).

Flujo de la interfaz:

```
Vista → JavaScript (fetch) → API REST → Controlador → Modelo → MySQL → JSON → Vista
```

- El login valida con `password_verify()` y guarda el usuario en `$_SESSION['user']`; `AuthMiddleware` redirige a `/login` si no hay sesión.
- El dashboard obtiene los conteos y el gráfico de productos por categoría desde `GET /api/productos`, `/api/categorias`, `/api/clientes` y `/api/pedidos`.
- **Productos** y **Categorías** tienen CRUD completo desde la interfaz. Clientes, estados, pedidos y detalle muestran una vista simple de módulo en desarrollo con los endpoints ya implementados.
- La vista de productos consume el mismo CRUD de la API: `GET`, `POST`, `PUT` y `DELETE`.

Capturas de referencia en `docs/img/web/`.

---

## 8. Pruebas

### Colección Postman

Importar `postman/KronoPrint_API.postman_collection.json`. La variable `baseUrl` ya apunta al entorno local. La colección contiene las 14 solicitudes que se documentan en el informe, ordenadas para ejecutarlas una por una:

| # | Método | Endpoint | Resultado esperado |
|---|---|---|---|
| 1 | GET | `/health` | `200` |
| 2 | GET | `/categorias` | `200` |
| 3 | POST | `/categorias` | `201` |
| 4 | GET | `/categorias/6` | `200` |
| 5 | PUT | `/categorias/6` | `200` |
| 6 | DELETE | `/categorias/6` | `200` |
| 7 | GET | `/productos` | `200` |
| 8 | GET | `/clientes` | `200` |
| 9 | GET | `/estados-pedido` | `200` |
| 10 | GET | `/pedidos/1` | `200` |
| 11 | GET | `/detalle-pedidos` | `200` |
| 12 | POST | `/clientes` (correo inválido) | `400` |
| 13 | POST | `/productos` (precio negativo) | `400` |
| 14 | GET | `/pedidos/999999` | `404` |

### Resultados

Las capturas de solicitud y respuesta están incluidas en el informe entregado (`3657_Quispe_Jesus_API_MVC.docx`); la colección permite reproducir cada prueba.

| Módulo | POST | GET | GET/{id} | PUT | DELETE |
|---|---|---|---|---|---|
| Categorías | ✅ | ✅ | ✅ | ✅ | ✅ |
| Productos | ✅ | ✅ | ✅ | ✅ | ✅ |
| Clientes | ✅ | ✅ | ✅ | ✅ | ✅ |
| Estados de pedido | ✅ | ✅ | ✅ | ✅ | ✅ |
| Pedidos | ✅ | ✅ | ✅ | ✅ | ✅ |
| Detalle de pedidos | ✅ | ✅ | ✅ | ✅ | ✅ |

---

## 9. Modelo de datos

| Tabla | Descripción |
|---|---|
| `categorias` | Líneas de producto. Baja lógica mediante `estado`. |
| `productos` | Catálogo con precio, stock y FK a categoría. Baja lógica mediante `estado`. |
| `clientes` | Datos de contacto; correo único. |
| `estados_pedido` | Catálogo de estados del pedido. |
| `pedidos` | Cabecera del pedido con cliente, estado, fecha y total. |
| `detalle_pedidos` | Líneas del pedido; `subtotal` es columna generada. |

Relaciones:

```
categorias 1 ─── N productos
clientes   1 ─── N pedidos
estados_pedido 1 ─── N pedidos
pedidos    1 ─── N detalle_pedidos   (ON DELETE CASCADE)
productos  1 ─── N detalle_pedidos
```

Reglas destacadas:

- `detalle_pedidos.subtotal` es `GENERATED ALWAYS AS (cantidad * precio_unitario) STORED`.
- `ON DELETE CASCADE` de `detalle_pedidos` hacia `pedidos`.
- `CHECK` en `precio`, `stock`, `cantidad`, `precio_unitario` y `total`.
- El total del pedido se recalcula desde sus detalles.
- `sp_obtener_historial_cliente` devuelve el historial de compras de un cliente.

---

## 10. Seguridad

- El archivo `.env` está en `.gitignore`; el repositorio solo incluye `.env.example`.
- Las consultas usan sentencias preparadas con parámetros vinculados.
- Los mensajes de error no exponen rutas, credenciales ni trazas de la base de datos.
- `vendor/` no se versiona; se regenera con `composer install`.

---

## 11. Autor

**Jesus Quispe Mallma**
Curso: Programación Web Básica · NRC 3657 · Periodo 2026-20
Correo: 47092631@mail.isil.pe

Proyecto académico desarrollado para el Proceso de Aprendizaje 4.
