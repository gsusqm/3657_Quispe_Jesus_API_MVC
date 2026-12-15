"use strict";

/*
 * Módulo de categorías (interfaz).
 * Consume la API REST del proyecto:
 *   GET    /api/categorias       -> listado
 *   POST   /api/categorias       -> crear
 *   PUT    /api/categorias/{id}  -> actualizar
 *   DELETE /api/categorias/{id}  -> baja lógica
 */
document.addEventListener("DOMContentLoaded", () => {
  const API = window.App.api("categorias");
  const state = { categories: [] };

  const $ = selector => document.querySelector(selector);
  const table = $("#categoriesTable");
  if (!table) return;

  const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, ch => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
  }[ch]));

  function showRequest(url) {
    const preview = $("#requestPreview");
    if (preview) preview.textContent = `GET ${url}`;
  }

  async function loadCategories() {
    showRequest(API);
    table.innerHTML = '<tr><td colspan="4" class="px-5 py-14 text-center text-slate-400">Consultando API...</td></tr>';

    try {
      const payload = await window.App.request(API);
      state.categories = payload.data || [];
      renderRows();
    } catch (error) {
      table.innerHTML = `<tr><td colspan="4" class="px-5 py-14 text-center text-rose-600">${escapeHtml(error.message)}</td></tr>`;
      window.App.showAlert?.($("#categoryAlert"), error.message, "error");
    }
  }

  function renderRows() {
    if (!state.categories.length) {
      table.innerHTML = '<tr><td colspan="4" class="px-5 py-14 text-center text-slate-400">No hay categorías registradas.</td></tr>';
      return;
    }

    table.innerHTML = state.categories.map(category => {
      const id = category.id_categoria;
      return `<tr class="hover:bg-slate-50/80">
        <td class="whitespace-nowrap px-5 py-4 text-slate-500">${escapeHtml(id)}</td>
        <td class="min-w-64 px-5 py-4">
          <p class="font-semibold text-slate-800">${escapeHtml(category.nombre)}</p>
          <p class="mt-1 text-xs text-slate-400">${escapeHtml(category.descripcion ?? "")}</p>
        </td>
        <td class="whitespace-nowrap px-5 py-4 text-center">
          <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">Activa</span>
        </td>
        <td class="whitespace-nowrap px-5 py-4 text-right">
          <button data-edit="${escapeHtml(id)}" class="mr-2 rounded-lg bg-amber-50 px-3 py-2 font-medium text-amber-700 hover:bg-amber-100">Editar</button>
          <button data-delete="${escapeHtml(id)}" class="rounded-lg bg-rose-50 px-3 py-2 font-medium text-rose-700 hover:bg-rose-100">Eliminar</button>
        </td>
      </tr>`;
    }).join("");
  }

  function openModal(category = null) {
    const modal = $("#categoryModal");
    const form = $("#categoryForm");
    if (!modal || !form) return;

    form.reset();
    form.dataset.mode = category ? "edit" : "create";
    form.elements.id.value = category?.id_categoria ?? "";
    form.elements.nombre.value = category?.nombre ?? "";
    form.elements.descripcion.value = category?.descripcion ?? "";

    const title = $("#categoryModalTitle");
    if (title) title.textContent = category ? "Editar categoría" : "Nueva categoría";

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.classList.add("modal-open");
    form.elements.nombre.focus();
  }

  function closeModal() {
    const modal = $("#categoryModal");
    modal?.classList.add("hidden");
    modal?.classList.remove("flex");
    document.body.classList.remove("modal-open");
  }

  async function saveCategory(event) {
    event.preventDefault();
    const form = event.currentTarget;
    if (!form.checkValidity()) return form.reportValidity();

    const raw = Object.fromEntries(new FormData(form));
    const editing = form.dataset.mode === "edit";

    const body = {
      nombre: raw.nombre.trim(),
      descripcion: raw.descripcion.trim()
    };

    const button = $("#saveCategoryButton");
    if (button) button.disabled = true;

    try {
      await window.App.request(editing ? `${API}/${raw.id}` : API, {
        method: editing ? "PUT" : "POST",
        body: JSON.stringify(body)
      });
      closeModal();
      window.App.showAlert?.($("#categoryAlert"), editing ? "Categoría actualizada correctamente." : "Categoría creada correctamente.", "success");
      await loadCategories();
    } catch (error) {
      window.App.showAlert?.($("#categoryAlert"), error.message, "error");
    } finally {
      if (button) button.disabled = false;
    }
  }

  async function deleteCategory(id) {
    if (!confirm("¿Seguro que quieres eliminar esta categoría?")) return;

    try {
      await window.App.request(`${API}/${id}`, { method: "DELETE" });
      window.App.showAlert?.($("#categoryAlert"), "Categoría eliminada correctamente.", "success");
      await loadCategories();
    } catch (error) {
      window.App.showAlert?.($("#categoryAlert"), error.message, "error");
    }
  }

  $("#reloadCategories")?.addEventListener("click", loadCategories);
  $("#newCategoryButton")?.addEventListener("click", () => openModal());
  $("#categoryForm")?.addEventListener("submit", saveCategory);
  document.querySelectorAll("[data-modal-close]").forEach(button => button.addEventListener("click", closeModal));

  table.addEventListener("click", event => {
    const edit = event.target.closest("[data-edit]");
    const remove = event.target.closest("[data-delete]");

    if (edit) {
      const category = state.categories.find(item => String(item.id_categoria) === edit.dataset.edit);
      if (category) openModal(category);
    }
    if (remove) deleteCategory(remove.dataset.delete);
  });

  document.addEventListener("keydown", event => {
    if (event.key === "Escape") closeModal();
  });

  loadCategories();
});
