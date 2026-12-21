<?php

/** Header admin pengganti sidebar. Variabel: $active ('ringkasan'|'mahasiswa'|'mentor'), $stats (opsional, untuk badge) */
$nav = [
    'ringkasan' => ['Ringkasan', 'dashboard', 'admin', 0],
    'mahasiswa' => ['Mahasiswa', 'school', 'admin/mahasiswa', (int) ($stats['tanpa_pembimbing'] ?? 0)],
    'mentor'    => ['Mentor', 'supervisor_account', 'admin/mentor', (int) ($stats['mentor_menunggu'] ?? 0)],
];
?>
<header class="sticky top-0 z-20 bg-white border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined w-10 h-10 rounded-xl bg-primary text-white grid place-items-center text-xl">menu_book</span>
            <div>
                <div class="font-headline font-bold leading-tight">Sistem Jurnal Magang</div>
                <div class="text-xs text-muted">Diskominfo Wonogiri</div>
            </div>
        </div>

        <nav aria-label="Menu Admin" class="order-last w-full md:order-none md:w-auto flex overflow-x-auto gap-1 bg-soft p-1 rounded-full border border-line">
            <?php foreach ($nav as $key => [$label, $icon, $path, $count]): ?>
                <a href="<?= base_url($path) ?>" <?= $active === $key ? 'aria-current="page"' : '' ?>
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold <?= $active === $key ? 'bg-primary text-white' : 'text-muted hover:bg-slate-200' ?>">
                    <span class="material-symbols-outlined text-base"><?= $icon ?></span><?= $label ?>
                    <?php if ($count > 0): ?>
                        <span class="min-w-5 h-5 px-1 grid place-items-center rounded-full bg-amber-100 text-amber-900 text-xs"><?= $count ?></span>
                    <?php endif ?>
                </a>
            <?php endforeach ?>
        </nav>

        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-full bg-tint grid place-items-center font-semibold">A</span>
            <div class="hidden lg:block">
                <div class="text-sm font-semibold leading-tight">Administrator</div>
                <div class="text-xs text-muted">Pengelola sistem</div>
            </div>
            <!-- Cocokkan dengan cara logout di partials/topbar atau admin_sidebar -->
            <a href="<?= base_url('logout') ?>" class="inline-flex items-center gap-2 rounded-full bg-soft border border-line px-4 py-2 text-sm font-semibold">
                <span class="material-symbols-outlined text-base">logout</span>Logout
            </a>
        </div>
    </div>
</header>