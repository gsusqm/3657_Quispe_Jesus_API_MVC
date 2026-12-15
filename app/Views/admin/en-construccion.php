<?php
/*
 * Vista simple para los módulos que todavía no tienen interfaz.
 * Muestra el estado del módulo y los endpoints que ya existen en la API.
 */
$title = $moduleName ?? 'Módulo';
$endpoints = $moduleEndpoints ?? [];
ob_start();
?>
<section class="flex min-h-[60vh] items-center justify-center">
  <div class="w-full max-w-2xl rounded-3xl border border-slate-200 bg-white p-10 text-center shadow-sm">
    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-sky-50 text-2xl text-sky-600">◷</span>
    <span class="mt-5 inline-flex rounded-full border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700">En desarrollo</span>
    <h2 class="mt-4 text-2xl font-bold text-slate-900"><?= htmlspecialchars($moduleName ?? 'Módulo') ?></h2>
    <p class="mt-2 text-slate-500">Este módulo estará disponible próximamente.</p>

    <?php if ($endpoints): ?>
      <div class="mt-7 border-t border-slate-100 pt-5 text-left">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Endpoints disponibles</p>
        <ul class="mt-3 grid gap-2 sm:grid-cols-2">
          <?php foreach ($endpoints as $endpoint):
              $parts = explode(' ', $endpoint, 2);
              $method = $parts[0] ?? '';
              $path = $parts[1] ?? '';
              $styles = [
                  'GET' => 'bg-sky-100 text-sky-700',
                  'POST' => 'bg-emerald-100 text-emerald-700',
                  'PUT' => 'bg-amber-100 text-amber-700',
                  'DELETE' => 'bg-rose-100 text-rose-700',
              ];
              $methodStyle = $styles[$method] ?? 'bg-slate-100 text-slate-600';
          ?>
            <li class="flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2">
              <span class="rounded px-1.5 py-0.5 text-[10px] font-bold <?= $methodStyle ?>"><?= htmlspecialchars($method) ?></span>
              <span class="truncate font-mono text-xs text-slate-700"><?= htmlspecialchars($path) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>/admin" class="mt-7 inline-flex rounded-xl bg-sky-600 px-5 py-2.5 font-semibold text-white hover:bg-sky-700">Volver al dashboard</a>
  </div>
</section>
<?php $content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php'; ?>
