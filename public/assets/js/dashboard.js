"use strict";

/*
 * Dashboard: obtiene los conteos reales desde la API y los muestra
 * en las tarjetas y en el gráfico de productos por categoría.
 */
document.addEventListener("DOMContentLoaded", () => {
  const setText = (id, value) => {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  };

  const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, ch => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
  }[ch]));

  const get = resource => window.App.request(window.App.api(resource));

  Promise.all([get("productos"), get("categorias"), get("clientes"), get("pedidos")])
    .then(([productos, categorias, clientes, pedidos]) => {
      const listaProductos = productos.data || [];
      const listaCategorias = categorias.data || [];

      setText("statProductos", listaProductos.length);
      setText("statCategorias", listaCategorias.length);
      setText("statClientes", (clientes.data || []).length);
      setText("statPedidos", (pedidos.data || []).length);

      // Gráfico simple: cantidad de productos por categoría
      const chart = document.getElementById("categoryChart");
      if (chart) {
        const conteo = listaCategorias.map(categoria => ({
          nombre: categoria.nombre,
          total: listaProductos.filter(p => Number(p.id_categoria) === Number(categoria.id_categoria)).length
        }));
        const maximo = Math.max(1, ...conteo.map(c => c.total));

        chart.innerHTML = conteo.map(c =>
          `<span class="flex-1 rounded-t-lg bg-gradient-to-t from-sky-600 to-sky-400" ` +
          `style="height:${Math.max(6, Math.round((c.total / maximo) * 100))}%" ` +
          `title="${escapeHtml(c.nombre)}: ${c.total} producto(s)"></span>`
        ).join("");
      }

      setText("dashboardStatus", "Datos actualizados desde la API.");
    })
    .catch(error => {
      setText("dashboardStatus", "No se pudieron cargar las métricas: " + error.message);
    });
});
