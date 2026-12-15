# Guion de sustentación · Escenario B

**Duración objetivo:** 5 minutos.
**Herramientas en pantalla:** XAMPP, SQLyog, Postman y Chrome.
**Enfoque:** presentación del proyecto, interfaz funcionando, base de datos y API. Sin recorrido de código.

---

## Antes de grabar

1. **XAMPP**: iniciar **Apache** y **MySQL**.
2. **SQLyog**: conectar a `localhost`, usuario `root`, base `kronoprint_db`. Dejar abierta la tabla `productos`.
3. **Chrome**: abrir `http://localhost/3657_Quispe_Jesus_API_MVC/public/login`.
4. **Postman**: dejar lista `GET http://localhost/3657_Quispe_Jesus_API_MVC/public/api/productos`.
5. Cerrar notificaciones, ocultar favoritos y probar 20 segundos de grabación.

Credenciales: `admin@kronoprint.pe` / `KronoPrint2026`.

---

## Bloque 1 · Presentación del proyecto (0:00 – 0:35)

**[EN PANTALLA]** Portada de KronoPrint en Chrome.

**[DECIR]**
> "Hola, soy Jesus Quispe Mallma y les presento KronoPrint, un sistema administrativo para una imprenta de sublimación y DTF.
> Permite gestionar productos, categorías, clientes, pedidos y el detalle de cada pedido. Está desarrollado en PHP con arquitectura MVC y base de datos MySQL, y toda la lógica está expuesta mediante una API REST con 30 endpoints, que es la que consume la interfaz que voy a mostrar.
> Para la demostración voy a usar XAMPP con Apache y MySQL, SQLyog para revisar la base de datos, Postman para probar la API y Chrome para abrir la aplicación."

---

## Bloque 2 · Login y sesión (0:35 – 1:10)

**[EN PANTALLA]** *Iniciar sesión* → primero con contraseña incorrecta.

**[DECIR]**
> "Empiezo por el acceso. Ingreso primero con una contraseña incorrecta para mostrar la validación: el sistema responde que las credenciales no son correctas porque la contraseña se compara con el hash guardado en la base de datos."

**[EN PANTALLA]** Ahora con la contraseña correcta → entra al dashboard.

**[DECIR]**
> "Con la contraseña correcta se crea la sesión y entro al panel. Las vistas internas están protegidas: si alguien intenta abrir el panel sin iniciar sesión, el sistema lo devuelve al login."

---

## Bloque 3 · Dashboard (1:10 – 1:35)

**[EN PANTALLA]** Dashboard con tarjetas, gráfico y accesos rápidos.

**[DECIR]**
> "Este es el dashboard. Las tarjetas se alimentan de la API: productos, categorías, clientes y pedidos. Abajo se ve el gráfico de productos por categoría y los accesos rápidos a Productos y Categorías."

---

## Bloque 4 · Productos (1:35 – 3:05)

**[EN PANTALLA]** Clic en *Productos*.

**[DECIR]**
> "Entro a Productos. La tabla se carga desde la API con el listado del catálogo, mostrando categoría, precio y stock. Voy a registrar uno nuevo."

**[EN PANTALLA]** *+ Nuevo producto* → completar y guardar.

**[DECIR]**
> "Completo nombre, categoría, precio, stock y descripción, y guardo. La vista envía la petición a la API; el controlador valida los datos; el modelo guarda en la base de datos y la respuesta vuelve a la vista, que actualiza la tabla sin recargar la página."

**[EN PANTALLA]** Verificar la fila y el mensaje. *Editar* → cambiar precio o stock → *Guardar*.

**[DECIR]**
> "Ahora lo edito: cambio el precio y el stock. Se envía una actualización a la API y el cambio se refleja en la tabla y en la base de datos."

**[EN PANTALLA]** *Eliminar* → confirmar.

**[DECIR]**
> "Por último lo elimino. En realidad se aplica una baja lógica: el producto pasa a inactivo y desaparece del listado, pero se conserva en la base de datos para no romper los pedidos que lo referencian."

---

## Bloque 5 · Categorías (3:05 – 3:30)

**[EN PANTALLA]** Volver al dashboard → *Gestionar categorías*.

**[DECIR]**
> "Categorías funciona con el mismo patrón. Entro desde el acceso rápido, veo el listado y creo una categoría: la vista envía el formulario a la API y la tabla se actualiza igual que en Productos."

**[EN PANTALLA]** *+ Nueva categoría* → nombre y descripción → *Guardar*.

---

## Bloque 6 · Base de datos en SQLyog (3:30 – 4:00)

**[EN PANTALLA]** SQLyog → `kronoprint_db` → `productos`.

**[DECIR]**
> "En SQLyog verifico que los cambios se guardaron. Aquí está la tabla `productos`, con su llave primaria y la llave foránea `id_categoria` que apunta a `categorias`. El producto que registré quedó guardado y el que eliminé aparece con estado inactivo, por eso ya no se muestra en la interfaz."

---

## Bloque 7 · API en Postman (4:00 – 4:35)

**[EN PANTALLA]** Postman → `GET /api/productos` → *Send*.

**[DECIR]**
> "La misma información se puede consultar directamente en la API. En Postman hago un GET a `/api/productos` y obtengo el código 200 con el listado en formato JSON: es la misma data que consume la interfaz."

*(Opcional: mostrar un segundo endpoint, por ejemplo `GET /api/pedidos/1`, para enseñar que la API cubre los demás módulos.)*

---

## Bloque 8 · Cierre (4:35 – 5:00)

**[DECIR]**
> "En resumen, KronoPrint integra una base de datos MySQL, una API REST con 30 endpoints y una interfaz con inicio de sesión, dashboard y CRUD de productos y categorías. Los demás módulos ya cuentan con su API y se muestran como módulos en desarrollo.
> El código está en el repositorio de GitHub y la base de datos en el script SQL. Gracias."

---

## Recurso opcional para el criterio de arquitectura

Si quieres reforzar el punto de MVC sin mostrar código, abre 10 segundos la carpeta del proyecto (Visual Studio Code o el explorador) y di:

> "El proyecto está separado en `Models` para el acceso a datos, `Views` para las pantallas y `Controllers` para procesar las peticiones. Las rutas de la API están en `routes/api.php` y las de la interfaz en `routes/web.php`."

No abras archivos ni expliques líneas: basta con nombrar las carpetas.

---

## Preguntas probables

| Pregunta | Respuesta corta |
|---|---|
| ¿Qué hace el sistema? | Gestiona productos, categorías, clientes, pedidos y detalle para una imprenta |
| ¿Cuántos endpoints tiene? | 30, cinco operaciones sobre seis tablas del negocio |
| ¿Cómo protege el panel? | Con sesión: si no hay usuario autenticado, redirige al login |
| ¿Cómo guarda la contraseña? | Con `password_hash` (bcrypt); se valida con `password_verify` |
| ¿Qué pasa al eliminar un producto? | Baja lógica: cambia a estado inactivo y deja de listarse |
| ¿Por qué solo dos módulos tienen vista? | Productos y Categorías demuestran el patrón completo; el resto ya tiene API y se muestra como módulo en desarrollo |

---

## No hacer

- No abrir código ni explicar métodos línea por línea (el Escenario B no lo exige).
- No mostrar contraseñas reales ni cadenas de conexión.
- No exceder los 5 minutos.
