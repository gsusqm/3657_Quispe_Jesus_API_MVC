"use strict";

/*
 * Módulo de productos (interfaz).
 * Consume la API REST del proyecto:
 *   GET    /api/productos          -> listado
 *   POST   /api/productos          -> crear
 *   PUT    /api/productos/{id}     -> actualizar
 *   DELETE /api/productos/{id}     -> eliminar
 * Las categorías del formulario se obtienen de GET /api/categorias.
 */
document.addEventListener("DOMContentLoaded", () => {
  const API = window.App.api("productos");
  const state = { products: [], categories: [] };

  const $ = selector => document.querySelector(selector);
  const table = $("#productsTable");
  if (!table) return;

  const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, ch => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
  }[ch]));

  function showRequest(url) {
    const preview = $("#requestPreview");
    if (preview) preview.textContent = `GET ${url}`;
  }

  /* Carga las categorías en el select del formulario */
  async function loadCategories() {
    try {
      const payload = await window.App.request(window.App.api("categorias"));
      state.categories = payload.data || [];

      const select = $("#productCategory");
      if (select) {
        select.innerHTML = '<option value="">Selecciona una categoría</option>' +
          state.categories.map(c =>
            `<option value="${escapeHtml(c.id_categoria)}">${escapeHtml(c.nombre)}</option>`
          ).join("");
      }
    } catch (error) {
      window.App.showAlert?.($("#productAlert"), "No se pudieron cargar las categorías: " + error.message, "error");
    }
  }

  /* Lista los productos desde la API */
  async function loadProducts() {
    showRequest(API);
    table.innerHTML = '<tr><td colspan="6" class="px-5 py-14 text-center text-slate-400">Consultando API...</td></tr>';

    try {
      const payload = await window.App.request(API);
      state.products = payload.data || [];
      renderRows();
    } catch (error) {
      table.innerHTML = `<tr><td colspan="6" class="px-5 py-14 text-center text-rose-600">${escapeHtml(error.message)}</td></tr>`;
      window.App.showAlert?.($("#productAlert"), error.message, "error");
    }
  }

  function renderRows() {
    if (!state.products.length) {
      table.innerHTML = '<tr><td colspan="6" class="px-5 py-14 text-center text-slate-400">No hay productos registrados.</td></tr>';
      return;
    }

    table.innerHTML = state.products.map(product => {
      const id = product.id_producto;
      const precio = Number(product.precio ?? 0);

      return `<tr class="hover:bg-slate-50/80">
        <td class="whitespace-nowrap px-5 py-4 text-slate-500">${escapeHtml(id)}</td>
        <td class="min-w-56 px-5 py-4">
          <p class="font-semibold text-slate-800">${escapeHtml(product.nombre)}</p>
          <p class="mt-1 text-xs text-slate-400">${escapeHtml(product.descripcion ?? "")}</p>
        </td>
        <td class="whitespace-nowrap px-5 py-4 text-slate-600">${escapeHtml(product.categoria ?? "")}</td>
        <td class="whitespace-nowrap px-5 py-4 font-medium">S/ ${precio.toFixed(2)}</td>
        <td class="whitespace-nowrap px-5 py-4 text-center">${escapeHtml(product.stock ?? 0)}</td>
        <td class="whitespace-nowrap px-5 py-4 text-right">
          <button data-edit="${escapeHtml(id)}" class="mr-2 rounded-lg bg-amber-50 px-3 py-2 font-medium text-amber-700 hover:bg-amber-100">Editar</button>
          <button data-delete="${escapeHtml(id)}" class="rounded-lg bg-rose-50 px-3 py-2 font-medium text-rose-700 hover:bg-rose-100">Eliminar</button>
        </td>
      </tr>`;
    }).join("");
  }

  function openModal(product = null) {
    const modal = $("#productModal");
    const form = $("#productForm");
    if (!modal || !form) return;

    form.reset();
    form.dataset.mode = product ? "edit" : "create";
    form.elements.id.value = product?.id_producto ?? "";
    form.elements.nombre.value = product?.nombre ?? "";
    form.elements.id_categoria.value = product?.id_categoria ?? "";
    form.elements.precio.value = product ? Number(product.precio).toFixed(2) : "";
    form.elements.stock.value = product ? (product.stock ?? 0) : 0;
    form.elements.descripcion.value = product?.descripcion ?? "";

    const title = $("#productModalTitle");
    if (title) title.textContent = product ? "Editar producto" : "Nuevo producto";

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.classList.add("modal-open");
    form.elements.nombre.focus();
  }

  function closeModal() {
    const modal = $("#productModal");
    modal?.classList.add("hidden");
    modal?.classList.remove("flex");
    document.body.classList.remove("modal-open");
  }

  async function saveProduct(event) {
    event.preventDefault();
    const form = event.currentTarget;
    if (!form.checkValidity()) return form.reportValidity();

    const raw = Object.fromEntries(new FormData(form));
    const editing = form.dataset.mode === "edit";

    // Cuerpo que espera la API de productos
    const body = {
      id_categoria: Number(raw.id_categoria),
      nombre: raw.nombre.trim(),
      descripcion: raw.descripcion.trim(),
      precio: Number(raw.precio),
      stock: Number(raw.stock || 0)
    };

    const button = $("#saveProductButton");
    if (button) button.disabled = true;

    try {
      await window.App.request(editing ? `${API}/${raw.id}` : API, {
        method: editing ? "PUT" : "POST",
        body: JSON.stringify(body)
      });
      closeModal();
      window.App.showAlert?.($("#productAlert"), editing ? "Producto actualizado correctamente." : "Producto creado correctamente.", "success");
      await loadProducts();
    } catch (error) {
      window.App.showAlert?.($("#productAlert"), error.message, "error");
    } finally {
      if (button) button.disabled = false;
    }
  }

  async function deleteProduct(id) {
    if (!confirm("¿Seguro que quieres desactivar este producto?")) return;

    try {
      await window.App.request(`${API}/${id}`, { method: "DELETE" });
      window.App.showAlert?.($("#productAlert"), "Producto desactivado correctamente.", "success");
      await loadProducts();
    } catch (error) {
      window.App.showAlert?.($("#productAlert"), error.message, "error");
    }
  }

  $("#reloadProducts")?.addEventListener("click", loadProducts);
  $("#newProductButton")?.addEventListener("click", () => openModal());
  $("#productForm")?.addEventListener("submit", saveProduct);
  document.querySelectorAll("[data-modal-close]").forEach(button => button.addEventListener("click", closeModal));

  table.addEventListener("click", event => {
    const edit = event.target.closest("[data-edit]");
    const remove = event.target.closest("[data-delete]");

    if (edit) {
      const product = state.products.find(item => String(item.id_producto) === edit.dataset.edit);
      if (product) openModal(product);
    }
    if (remove) deleteProduct(remove.dataset.delete);
  });

  document.addEventListener("keydown", event => {
    if (event.key === "Escape") closeModal();
  });

  loadCategories();
  loadProducts();
});
