# Guion de sustentación · Escenario B (API + interfaz)

**Duración objetivo:** 5 minutos (máximo permitido en Escenario B).
**Herramientas:** navegador (interfaz), phpMyAdmin (base de datos) y Postman (un endpoint).
**Módulo demostrado:** Productos (CRUD completo desde la interfaz).

---

## Antes de grabar

1. Iniciar **Apache** y **MySQL** en XAMPP.
2. Abrir `http://localhost/3657_Quispe_Jesus_API_MVC/public` y comprobar que carga la portada.
3. Tener abiertas las pestañas: la aplicación (login), phpMyAdmin (`kronoprint_db` → `productos`) y Postman (`GET /api/productos`).
4. Credenciales demo: `admin@kronoprint.pe` / `KronoPrint2026`.
5. Cerrar notificaciones y ventanas que distraigan. Hablar despacio y mirar a la cámara o a la pantalla.

---

## Bloque 1 · Presentación (0:00 – 0:25)

**[EN PANTALLA]** Portada de KronoPrint.

**[DECIR]**
> "Hola, mi nombre es Jesus Quispe Mallma. Este es mi proyecto KronoPrint, un sistema administrativo para una imprenta, desarrollado en PHP con arquitectura MVC y base de datos MySQL. En este video voy a demostrar el Escenario B: la interfaz con inicio de sesión, el dashboard y una funcionalidad completa recorriendo Vista, Controlador, Modelo y Base de Datos."

---

## Bloque 2 · Login, sesión y acceso restringido (0:25 – 1:10)

**[EN PANTALLA]** Clic en *Iniciar sesión*.

**[DECIR]**
> "Empiezo en el login. Primero voy a intentar entrar con una contraseña incorrecta para mostrar la validación."

**[EN PANTALLA]** Escribir `admin@kronoprint.pe` y una contraseña incorrecta → *Acceder*. Debe aparecer el mensaje "Las credenciales no son correctas.".

**[DECIR]**
> "El formulario envía el correo y la contraseña por POST al archivo `routes/web.php`, que llama al `AuthController`. El controlador busca al usuario en la tabla `usuarios` con el modelo `Usuario`, y compara la contraseña con `password_verify` contra el hash guardado en la base de datos. Si no coincide, redirige al login con el mensaje de error."

**[EN PANTALLA]** Escribir la contraseña correcta `KronoPrint2026` → *Acceder*. Entra al dashboard.

**[DECIR]**
> "Ahora ingreso con las credenciales correctas. Al validar, el controlador crea la sesión con `$_SESSION['user']` y redirige a `/admin`. Si alguien intenta entrar directo a `/admin` sin iniciar sesión, el `AuthMiddleware` lo devuelve al login."

**[EN PANTALLA]** Abrir una pestaña nueva y entrar a `.../public/admin` (sin sesión) para mostrar la redirección al login. Cerrar esa pestaña y volver a la sesión iniciada.

---

## Bloque 3 · Dashboard (1:10 – 1:45)

**[EN PANTALLA]** Dashboard con las tarjetas y el gráfico.

**[DECIR]**
> "Este es el dashboard. Las tarjetas no son texto fijo: se cargan desde la API. `dashboard.js` hace peticiones a `/api/productos`, `/api/categorias`, `/api/clientes` y `/api/pedidos`, y muestra el total de registros de cada tabla. El gráfico muestra cuántos productos hay por categoría."

**[EN PANTALLA]** Señalar las tarjetas (6 productos, 5 categorías, 4 clientes, 4 pedidos).

---

## Bloque 4 · CRUD de productos desde la interfaz (1:45 – 3:10)

**[EN PANTALLA]** Clic en *Productos* en el menú lateral.

**[DECIR]**
> "Entro al módulo de Productos. Esta tabla se llena con `GET /api/productos`. Muestro el id, nombre, categoría, precio y stock."

**[EN PANTALLA]** Clic en *+ Nuevo producto*.

**[DECIR]**
> "Voy a registrar un producto nuevo. El formulario me pide nombre, categoría, precio, stock y descripción. La lista de categorías también viene de la API, de `GET /api/categorias`, porque un producto debe pertenecer a una categoría existente."

**[EN PANTALLA]** Llenar: nombre `Polo Demo`, categoría `Polos Hombre`, stock `20`, precio `39.9`, descripción `Producto de prueba`. → *Guardar*.

**[DECIR]**
> "Al guardar, `productos.js` envía un POST a `/api/productos` con estos datos en formato JSON. La API responde 201 y luego la tabla se vuelve a cargar automáticamente."

**[EN PANTALLA]** Verificar que el producto aparece en la tabla y el mensaje verde "Producto creado correctamente.".

**[DECIR]**
> "Ahora lo edito. Cambio el precio y el stock."

**[EN PANTALLA]** Clic en *Editar* del producto nuevo → cambiar precio a `45`, stock a `25` → *Guardar*. Verificar el cambio en la fila.

**[DECIR]**
> "La edición envía un PUT a `/api/productos/{id}`. El JS lee el id del formulario y arma la ruta. El registro se actualiza en la base de datos y la tabla refleja el cambio."

**[EN PANTALLA]** Clic en *Eliminar* del producto nuevo → aceptar la confirmación. Verificar que desaparece.

**[DECIR]**
> "Por último, elimino el producto con `DELETE /api/productos/{id}`. El navegador pide confirmación, el JS llama a la API y la tabla se recarga. El producto ya no está en la lista."

---

## Bloque 5 · Base de datos (3:10 – 3:35)

**[EN PANTALLA]** phpMyAdmin → `kronoprint_db` → tabla `productos` (pestaña Examinar), con la fila nueva visible si aún no se eliminó; si ya se eliminó, mostrar la tabla y la estructura.

**[DECIR]**
> "Aquí verifico la persistencia en la base de datos: la tabla `productos` está en MySQL, con su llave primaria y la llave foránea `id_categoria` que apunta a `categorias`. El producto creado quedó guardado y al eliminarlo desapareció. La interfaz no guarda datos en el navegador: todo pasa por la API y la base de datos."

---

## Bloque 6 · Flujo Vista → API → Controlador → Modelo → BD → Vista (3:35 – 4:35)

**[EN PANTALLA]** Abrir el editor de código y mostrar, en este orden:

1. `public/assets/js/productos.js` → función `saveProduct` (el `fetch` con POST).
2. `public/index.php` → `routes/web.php` / `routes/api.php`.
3. `app/Controllers/ProductoController.php` → método `store`.
4. `app/Models/Producto.php` → método `crear`.
5. `core/Response.php` → `success()`.

**[DECIR]**
> "Ahora explico el recorrido completo al crear un producto.
> Primero, el usuario hace clic en Guardar y `productos.js` toma los datos del formulario y llama con `fetch` a la API, enviando un POST a `/api/productos`.
> Segundo, la petición entra por `public/index.php`, que carga las rutas y usa el `Router` para buscar la ruta `POST /api/productos`, definida en `routes/api.php`.
> Tercero, esa ruta llama al controlador `ProductoController`, método `store`. El controlador valida que `id_categoria`, `nombre` y `precio` sean obligatorios, que el precio sea numérico y positivo, y que el stock sea válido. Si algo falla, devuelve un 400 con un mensaje claro.
> Cuarto, si todo es correcto, el controlador llama al modelo `Producto`, método `crear`, que ejecuta un `INSERT INTO productos` con una consulta preparada de PDO.
> Quinto, MySQL guarda el registro y el modelo devuelve el id generado. El controlador responde con `Response::success` y el código 201.
> Finalmente, `productos.js` recibe el JSON, cierra el formulario, muestra el mensaje de éxito y vuelve a llamar a `GET /api/productos` para actualizar la tabla. El recorrido es: Vista, API, Controlador, Modelo, Base de datos, y de vuelta a la Vista."

**Nota:** para el borrado y la edición es el mismo recorrido, solo cambia el método HTTP (`DELETE` o `PUT`) y la ruta con el `{id}`.

---

## Bloque 7 · Postman, un endpoint (4:35 – 4:55)

**[EN PANTALLA]** Postman → `GET http://localhost/3657_Quispe_Jesus_API_MVC/public/api/productos` → *Send*.

**[DECIR]**
> "La misma API se puede probar directamente. En Postman hago un GET a `/api/productos` y obtengo la respuesta JSON con el código 200 y la lista de productos que acabo de ver en la interfaz."

*(Opcional: mostrar también `POST /api/productos` o `GET /productos/1`.)*

---

## Bloque 8 · Cierre (4:55 – 5:00)

**[DECIR]**
> "En resumen: el proyecto tiene arquitectura MVC, conexión a MySQL con PDO, API REST, e interfaz con login, dashboard y CRUD de productos funcionando. El código está en el repositorio de GitHub, la base de datos en el script `kronoprint_db.sql` y las pruebas en Postman. Gracias."

---

## Preguntas que puede hacer el docente (respuestas cortas)

| Pregunta | Respuesta esperada |
|---|---|
| ¿Dónde está el Modelo, la Vista y el Controlador? | Modelo en `app/Models`, Vista en `app/Views`, Controlador en `app/Controllers`. Las rutas están en `routes/web.php` y `routes/api.php`. |
| ¿Cómo protege las rutas administrativas? | `AuthMiddleware::handle()` verifica `$_SESSION['user']` antes de mostrar `/admin` y `/admin/productos`; si no existe la sesión, redirige a `/login`. |
| ¿Cómo guarda la contraseña? | Con `password_hash()` (bcrypt) y la valida con `password_verify()`. Nunca se guarda en texto plano. |
| ¿Qué pasa si falla la validación? | El controlador devuelve `400` con `{success:false, message:"..."}` y el JS muestra el mensaje en la alerta. |
| ¿Cómo evita la inyección SQL? | Todas las consultas usan PDO con sentencias preparadas y parámetros vinculados. |
| ¿Dónde se ve la base de datos? | En `database/kronoprint_db.sql`; se importa en MySQL y crea las 6 tablas del negocio, la tabla `usuarios`, los datos de prueba y el procedimiento almacenado. |
| ¿Qué pasa si se elimina un producto que está en un pedido? | La base de datos tiene una llave foránea; el controlador captura el error de integridad y responde `400` con un mensaje explicativo. |
| ¿Por qué el dashboard muestra los datos reales? | `dashboard.js` consulta `GET /api/productos`, `/api/categorias`, `/api/clientes` y `/api/pedidos` y cuenta los registros. |

---

## No hacer en el video

- No leer código línea por línea: explicar el propósito de cada archivo y el recorrido.
- No mostrar la consola de errores ni datos sensibles (contraseñas reales, cadenas de conexión).
- No exceder los 5 minutos en Escenario B.
