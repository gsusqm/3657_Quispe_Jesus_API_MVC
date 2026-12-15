# Guion de sustentación · Escenario B

**Duración objetivo:** 5 minutos.
**Herramientas:** XAMPP, SQLyog, Visual Studio Code, Postman y Chrome.
**Módulos demostrados:** Productos (flujo principal) y Categorías (mismo patrón).

---

## Antes de grabar

1. **XAMPP**: iniciar **Apache** y **MySQL**.
2. **SQLyog**: conectar a `localhost`, usuario `root`, base `kronoprint_db`. Dejar abierta la tabla `productos`.
3. **Visual Studio Code**: abrir la carpeta `3657_Quispe_Jesus_API_MVC`.
4. **Chrome**: abrir `http://localhost/3657_Quispe_Jesus_API_MVC/public/login`.
5. **Postman**: dejar lista la solicitud `GET http://localhost/3657_Quispe_Jesus_API_MVC/public/api/productos`.
6. Cerrar notificaciones, ocultar favoritos y probar 20 segundos de grabación.

Credenciales: `admin@kronoprint.pe` / `KronoPrint2026`.

---

## Bloque 1 · Presentación y herramientas (0:00 – 0:25)

**[EN PANTALLA]** Portada de KronoPrint en Chrome.

**[DECIR]**
> "Hola, soy Jesus Quispe Mallma y este es mi proyecto KronoPrint, un sistema administrativo para una imprenta, desarrollado en PHP con arquitectura MVC y base de datos MySQL.
> Para la demostración voy a usar cinco herramientas: XAMPP, que levanta Apache y MySQL; SQLyog, para revisar la base de datos; Visual Studio Code, para mostrar el código; Postman, para probar la API; y Chrome, donde abro la aplicación."

---

## Bloque 2 · Login y sesión (0:25 – 1:00)

**[EN PANTALLA]** Clic en *Iniciar sesión*. Primero una contraseña incorrecta.

**[DECIR]**
> "Empiezo por el login. Voy a ingresar con una contraseña incorrecta para mostrar la validación."

**[EN PANTALLA]** Correo correcto + contraseña incorrecta → *Acceder*.
> "El sistema responde 'Las credenciales no son correctas'. El formulario envía los datos al controlador de autenticación, que busca al usuario y compara la contraseña con `password_verify` contra el hash guardado en la base de datos."

**[EN PANTALLA]** Contraseña correcta → *Acceder*. Entra al dashboard.

**[DECIR]**
> "Con la contraseña correcta se crea la sesión y me redirige al panel. Las rutas del panel están protegidas: si alguien intenta entrar sin sesión, el middleware lo devuelve al login."

---

## Bloque 3 · Dashboard (1:00 – 1:25)

**[EN PANTALLA]** Dashboard con tarjetas, gráfico y accesos rápidos.

**[DECIR]**
> "Este es el dashboard. Las tarjetas se alimentan de la API: productos, categorías, clientes y pedidos. Abajo tengo el gráfico de productos por categoría y los accesos rápidos a Productos y Categorías."

---

## Bloque 4 · Productos (1:25 – 3:00)

**[EN PANTALLA]** Clic en *Productos*.

**[DECIR]**
> "Entro a Productos. La tabla se carga con `GET /api/productos`. Voy a registrar uno nuevo."

**[EN PANTALLA]** *+ Nuevo producto* → completar nombre, categoría, stock, precio y descripción → *Guardar*.

**[DECIR]**
> "Completo el formulario y guardo. La vista envía un POST a la API, la API valida los datos y responde 201. La tabla se actualiza sola."

**[EN PANTALLA]** Verificar la fila y el mensaje verde. *Editar* → cambiar precio o stock → *Guardar*.

**[DECIR]**
> "Ahora lo edito: cambio el precio y el stock, y guardo. La vista envía un PUT con el identificador del producto."

**[EN PANTALLA]** *Eliminar* → confirmar.

**[DECIR]**
> "Por último lo elimino. En realidad se aplica una baja lógica: el producto cambia su estado a inactivo y desaparece del listado, pero se conserva en la base de datos para no romper los pedidos que lo referencian."

---

## Bloque 5 · Categorías (3:00 – 3:25)

**[EN PANTALLA]** Volver al dashboard → acceso rápido *Gestionar categorías*.

**[DECIR]**
> "Categorías funciona con el mismo patrón. Entro desde el acceso rápido del dashboard, veo el listado y creo una categoría."

**[EN PANTALLA]** *+ Nueva categoría* → nombre y descripción → *Guardar*.

**[DECIR]**
> "La vista envía el formulario a `POST /api/categorias`, el controlador valida, el modelo guarda y la tabla se recarga. El recorrido es el mismo que en Productos."

---

## Bloque 6 · Base de datos en SQLyog (3:25 – 3:55)

**[EN PANTALLA]** SQLyog → `kronoprint_db` → tabla `productos` (y `categorias` si se creó).

**[DECIR]**
> "En SQLyog verifico la persistencia. Aquí está la tabla `productos`, con su llave primaria y la llave foránea `id_categoria` que apunta a `categorias`. Los cambios que hice desde la interfaz están guardados en MySQL: la vista no guarda nada en el navegador, todo pasa por la API y la base de datos."

---

## Bloque 7 · Código en Visual Studio Code (3:55 – 4:40)

**[EN PANTALLA]** Abrir en orden:
1. `public/assets/js/productos.js` → función `saveProduct`.
2. `routes/api.php` → ruta `POST /api/productos`.
3. `app/Controllers/ProductoController.php` → método `store`.
4. `app/Models/Producto.php` → método `crear`.
5. `core/Response.php` → `success()`.

**[DECIR]**
> "Ahora el recorrido en el código.
> En `productos.js`, la función `saveProduct` toma los datos del formulario y hace un POST a `/api/productos`.
> La petición entra por `public/index.php`, que usa el Router para buscar la ruta definida en `routes/api.php`.
> Esa ruta llama al `ProductoController`, método `store`, que valida los campos obligatorios y los tipos de datos.
> Si todo está correcto, el controlador llama al modelo `Producto`, método `crear`, que ejecuta un `INSERT` con una consulta preparada de PDO.
> MySQL guarda el registro y el controlador responde con `Response::success` y el código 201.
> Finalmente, la vista recibe el JSON, muestra el mensaje y vuelve a pedir `GET /api/productos` para actualizar la tabla."

---

## Bloque 8 · Postman y cierre (4:40 – 5:00)

**[EN PANTALLA]** Postman → `GET /api/productos` → *Send*.

**[DECIR]**
> "La misma API se puede probar directamente. En Postman hago un GET a `/api/productos` y obtengo el código 200 con el listado en JSON.
> En resumen: el proyecto tiene arquitectura MVC, conexión a MySQL con PDO, API REST e interfaz con login, dashboard y CRUD de productos y categorías. El código está en GitHub y la base de datos en el script SQL. Gracias."

---

## Preguntas probables

| Pregunta | Respuesta corta |
|---|---|
| ¿Dónde está Modelo, Vista y Controlador? | `app/Models`, `app/Views`, `app/Controllers`; rutas en `routes/web.php` y `routes/api.php` |
| ¿Cómo protege `/admin`? | `AuthMiddleware` revisa `$_SESSION['user']`; si no existe, redirige a `/login` |
| ¿Cómo guarda la contraseña? | `password_hash()` (bcrypt) y `password_verify()`; nunca en texto plano |
| ¿Cómo evita inyección SQL? | PDO con sentencias preparadas y parámetros vinculados |
| ¿Qué pasa si falla una validación? | Responde `400` con `{success:false, message:"..."}` y la vista muestra el error |
| ¿Qué pasa al borrar un producto usado en un pedido? | La llave foránea lo impide; el controlador responde `400` con un mensaje claro |
| ¿Por qué solo dos módulos tienen vista? | Productos y Categorías demuestran el patrón completo; el resto ya tiene su API y se muestra como módulo en desarrollo |

---

## No hacer

- No leer código línea por línea: explica el propósito de cada archivo.
- No mostrar contraseñas reales ni cadenas de conexión.
- No exceder los 5 minutos.
