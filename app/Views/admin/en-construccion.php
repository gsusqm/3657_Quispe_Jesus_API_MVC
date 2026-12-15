<?php
/*
 * Vista simple para los módulos que todavía no tienen interfaz.
 */
$title = $moduleName ?? 'Módulo';
ob_start();
?>
<section class="flex min-h-[60vh] items-center justify-center">
  <div class="w-full max-w-xl rounded-3xl border border-slate-200 bg-white p-10 text-center shadow-sm">
    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-sky-50 text-2xl text-sky-600">◷</span>
    <span class="mt-5 inline-flex rounded-full border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700">En desarrollo</span>
    <h2 class="mt-4 text-2xl font-bold text-slate-900"><?= htmlspecialchars($moduleName ?? 'Módulo') ?></h2>
    <p class="mt-2 text-slate-500">Este módulo estará disponible próximamente.</p>
    <a href="<?= BASE_URL ?>/admin" class="mt-7 inline-flex rounded-xl bg-sky-600 px-5 py-2.5 font-semibold text-white hover:bg-sky-700">Volver al dashboard</a>
  </div>
</section>
<?php $content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php'; ?>
