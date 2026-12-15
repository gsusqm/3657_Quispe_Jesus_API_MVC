<?php
/*
 * Dashboard del panel administrativo.
 * Las métricas se cargan desde la API con assets/js/dashboard.js.
 */
$title = 'Dashboard';
$pageScript = 'dashboard.js';
ob_start();
?>
<section>
  <p class="text-sm font-semibold text-sky-600">Resumen general</p>
  <h2 class="mt-1 text-3xl font-bold">Hola, <?= htmlspecialchars($_SESSION['user']['name'] ?? 'Administrador') ?></h2>
  <p class="mt-2 text-slate-500">Estado actual de KronoPrint según los datos de la base de datos.</p>
</section>

<section class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
  <article class="admin-card">
    <p class="text-sm text-slate-500">Productos</p>
    <p id="statProductos" class="mt-3 text-3xl font-bold">—</p>
    <p class="mt-4 text-xs text-slate-400">Registros en el catálogo</p>
  </article>
  <article class="admin-card">
    <p class="text-sm text-slate-500">Categorías</p>
    <p id="statCategorias" class="mt-3 text-3xl font-bold">—</p>
    <p class="mt-4 text-xs text-slate-400">Líneas de producto activas</p>
  </article>
  <article class="admin-card">
    <p class="text-sm text-slate-500">Clientes</p>
    <p id="statClientes" class="mt-3 text-3xl font-bold">—</p>
    <p class="mt-4 text-xs text-slate-400">Clientes registrados</p>
  </article>
  <article class="admin-card">
    <p class="text-sm text-slate-500">Pedidos</p>
    <p id="statPedidos" class="mt-3 text-3xl font-bold">—</p>
    <p class="mt-4 text-xs text-slate-400">Pedidos en el sistema</p>
  </article>
</section>

<section class="mt-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]">
  <article class="admin-card">
    <h3 class="font-bold">Productos por categoría</h3>
    <p id="dashboardStatus" class="mt-1 text-sm text-slate-500">Consultando la API...</p>
    <div id="categoryChart" class="mt-8 flex h-56 items-end gap-3 border-b border-l border-slate-200 p-3"></div>
  </article>
  <article class="admin-card">
    <h3 class="font-bold">Accesos rápidos</h3>
    <div class="mt-5 space-y-3">
      <a href="<?= BASE_URL ?>/admin/productos" class="quick-link"><span>Gestionar productos</span><span>→</span></a>
      <a href="<?= BASE_URL ?>/admin/categorias" class="quick-link"><span>Gestionar categorías</span><span>→</span></a>
      <a href="<?= BASE_URL ?>/" class="quick-link"><span>Ver portada</span><span>→</span></a>
    </div>
  </article>
</section>
<?php $content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php'; ?>
