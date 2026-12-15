<?php
/*
 * Vista común para los módulos que aún no tienen interfaz.
 * Muestra el estado del desarrollo y los endpoints ya disponibles en la API.
 */
$title = $moduleName ?? 'Módulo';
$endpoints = $moduleEndpoints ?? [];
ob_start();
?>
<section>
  <span class="inline-flex rounded-full border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700">En desarrollo</span>
  <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900"><?= htmlspecialchars($moduleName ?? 'Módulo') ?></h2>
  <p class="mt-2 max-w-2xl text-slate-500"><?= htmlspecialchars($moduleDescription ?? '') ?></p>
</section>

<section class="mt-7 grid gap-6 xl:grid-cols-[1.4fr_1fr]">
  <article class="admin-card">
    <h3 class="font-bold">API disponible</h3>
    <p class="mt-1 text-sm text-slate-500">El módulo ya está implementado en la API REST y responde a las siguientes rutas:</p>
    <ul class="mt-4 space-y-2">
      <?php foreach ($endpoints as $endpoint): ?>
        <li class="rounded-lg bg-slate-50 px-3 py-2 font-mono text-xs text-slate-700"><?= htmlspecialchars($endpoint) ?></li>
      <?php endforeach; ?>
    </ul>
  </article>
  <article class="admin-card">
    <h3 class="font-bold">Próximos pasos</h3>
    <p class="mt-1 text-sm text-slate-500">La vista seguirá el mismo patrón de Productos y Categorías:</p>
    <ol class="mt-4 space-y-2 text-sm text-slate-600">
      <li>1. Tabla con los registros obtenidos de la API.</li>
      <li>2. Formulario para crear y editar.</li>
      <li>3. Validaciones y mensajes de error.</li>
      <li>4. Actualización automática del listado.</li>
    </ol>
    <a href="<?= BASE_URL ?>/admin/productos" class="quick-link mt-5"><span>Ver módulo Productos</span><span>→</span></a>
  </article>
</section>
<?php $content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php'; ?>
