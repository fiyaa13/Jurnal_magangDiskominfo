<?php

/**
 * Dashboard Mahasiswa — SIAMANG
 *
 * @var array|null $profile
 * @var int        $totalJurnal
 * @var int        $hariHadir
 */
helper('user');
$displayName = current_user_display()['name'];

$profile     = $profile ?? null;
$totalJurnal = $totalJurnal ?? 0;
$hariHadir   = $hariHadir ?? 0;

$profileFields = [
  'nim'              => 'NIM',
  'asal_universitas' => 'Asal Universitas',
  'bidang_magang'    => 'Bidang Magang',
  'periode_magang'   => 'Periode Magang',
  'pembimbing'       => 'Pembimbing Lapangan',
];
$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrCQECsX1t-DEF7pZr3sT5I3X8UDcQUt0HZazuIOGes1yMSqNndy6XKzOHsAVfqxGw5o4EsbE_Ie7ykTZc-cBvgi3O8sa2TdaYiJVxRCF1xQpePLjbI1txNKbRlgDBFSGq7WFNholWdil8FIcw4qWUVxLau4LTHGG-_wP6yyw67Kma5rOvA3fkUgUmtO5ivvdpYxTvHkN1ZkTEnVIPgeaJSooPUFF-Rytac8o0J2yQYXErWaPD2Re5Dlf_yBtLuB_f25';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Mahasiswa — SIAMANG</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#003877',
            tint: '#C6D7FD',
            soft: '#F1F4F8',
            line: '#C2C6D3',
            muted: '#424751',
            ink: '#181C1F'
          },
          fontFamily: {
            headline: ['"Mona Sans"', 'sans-serif'],
            body: ['Commissioner', 'sans-serif']
          },
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wght@600;700&amp;family=Commissioner:wght@400;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&amp;display=block" rel="stylesheet">
  <style>
    [hidden] {
      display: none !important;
    }
  </style>
</head>

<body class="bg-[#DFE2EF] text-ink font-body antialiased min-h-screen flex flex-col">

  <header class="sticky top-0 z-20 bg-white border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined w-10 h-10 rounded-xl bg-primary text-white grid place-items-center text-xl">menu_book</span>
        <div>
          <div class="font-headline font-bold leading-tight">Sistem Jurnal Magang</div>
          <div class="text-xs text-muted">Diskominfo Wonogiri</div>
        </div>
      </div>
      <nav aria-label="Menu Mahasiswa" class="order-last w-full md:order-none md:w-auto flex overflow-x-auto gap-1 bg-soft p-1 rounded-full border border-line text-sm font-semibold">
        <a href="<?= base_url('dashboard') ?>" aria-current="page" class="inline-flex items-center gap-2 rounded-full px-4 py-2 bg-primary text-white">
          <span class="material-symbols-outlined text-base">dashboard</span>Dashboard
        </a>
        <a href="<?= base_url('journal') ?>" class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-muted">
          <span class="material-symbols-outlined text-base">description</span>E-Journal Harian
          <span class="min-w-5 h-5 px-1 grid place-items-center rounded-full bg-tint text-ink text-xs"><?= (int) $totalJurnal ?></span>
        </a>
      </nav>
      <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 rounded-full bg-soft border border-line p-1 pr-4">
          <span class="w-8 h-8 rounded-full bg-primary text-white grid place-items-center text-sm font-semibold"><?= esc(name_initials($displayName)) ?></span>
          <span class="text-sm font-semibold"><?= esc($displayName) ?></span>
        </div>
        <!-- Cocokkan dengan cara logout di partials/topbar atau sidebar -->
        <a href="<?= base_url('logout') ?>" class="inline-flex items-center gap-2 rounded-full bg-soft border border-line px-4 py-2 text-sm font-semibold">
          <span class="material-symbols-outlined text-base">logout</span>Logout
        </a>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 flex flex-col gap-6">

    <section class="relative overflow-hidden rounded-2xl bg-primary text-white p-8 flex flex-wrap items-center justify-between gap-6">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
      <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
      <div class="relative">
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold uppercase tracking-wider">
          <span class="rounded-full bg-green-100 text-green-900 px-4 py-1">Magang Aktif</span>
          <span class="text-blue-200">Dashboard Mahasiswa · Portal Jurnal Magang</span>
        </div>
        <h1 class="font-headline text-3xl font-bold mt-2">Halo, <?= esc($displayName) ?></h1>
        <p id="wc-date">Selamat bekerja hari ini</p>
      </div>
      <div class="relative rounded-2xl bg-[#0B4F9E]/80 px-6 py-4 text-right">
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Waktu Saat Ini</div>
        <div id="clock" class="font-headline text-4xl font-bold">--:--</div>
      </div>
    </section>

    <?php foreach (['success' => 'bg-green-100 text-green-900', 'error' => 'bg-red-100 text-red-900'] as $key => $kelas): ?>
      <?php if (session()->getFlashdata($key)): ?>
        <div role="alert" class="rounded-xl p-4 text-sm <?= $kelas ?>"><?= esc(session()->getFlashdata($key)) ?></div>
      <?php endif ?>
    <?php endforeach ?>

    <section aria-label="Ringkasan Aktivitas" class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <article class="relative overflow-hidden rounded-2xl bg-primary text-white p-6 shadow-sm">
        <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-0 w-full h-full object-cover object-left opacity-20">
        <h2 class="relative text-xs font-semibold uppercase tracking-wider">Total Jurnal</h2>
        <p class="relative mt-4"><span class="font-headline text-4xl font-bold"><?= (int) $totalJurnal ?></span> <span class="text-xs">entri</span></p>
      </article>
      <article class="rounded-2xl bg-white border border-line p-6 shadow-sm">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-muted">Hari Hadir</h2>
        <p class="mt-4"><span class="font-headline text-4xl font-bold"><?= (int) $hariHadir ?></span> <span class="text-xs text-muted">hari</span></p>
      </article>
      <article class="rounded-2xl bg-white border border-line p-6 shadow-sm">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-muted">Periode Magang</h2>
        <p class="mt-4 font-headline text-xl font-bold"><?= esc($profile['periode_magang'] ?? '—') ?></p>
      </article>
    </section>

    <section aria-label="Data Mahasiswa" class="rounded-2xl bg-white border border-line p-6 shadow-sm flex flex-col gap-4">
      <h2 class="font-headline font-bold">Data Mahasiswa</h2>
      <?php if ($profile): ?>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <?php foreach ($profileFields as $key => $label): ?>
            <li class="rounded-xl bg-soft border border-line px-4 py-2 <?= $key === 'pembimbing' ? 'sm:col-span-2' : '' ?>">
              <div class="text-xs font-semibold uppercase tracking-wider text-muted"><?= $label ?></div>
              <div class="font-headline font-bold"><?= esc($profile[$key] ?? '—') ?></div>
            </li>
          <?php endforeach ?>
        </ul>
      <?php else: ?>
        <div class="rounded-xl bg-amber-100 text-amber-900 p-4 text-sm">Data profil mahasiswa belum lengkap.</div>
      <?php endif ?>
    </section>

    <section aria-label="Akses Cepat" class="rounded-2xl bg-white border border-line p-6 shadow-sm flex flex-col gap-4">
      <h2 class="font-headline font-bold">Akses Cepat</h2>
      <a href="<?= base_url('journal') ?>" class="md:w-1/2 rounded-xl bg-soft border border-line hover:border-primary p-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <span class="material-symbols-outlined w-11 h-11 shrink-0 rounded-xl bg-primary text-white grid place-items-center text-xl">description</span>
          <div>
            <div class="font-headline font-bold">E-Journal Harian</div>
            <div class="text-sm text-muted">Tulis dan kelola catatan kegiatan magang harian kamu</div>
          </div>
        </div>
        <span class="shrink-0 rounded-full bg-tint px-4 py-1 text-xs font-semibold"><?= (int) $totalJurnal ?> entri</span>
      </a>
    </section>
  </main>

  <footer class="border-t border-[#0B4F9E] bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap justify-between gap-2 text-xs text-[#ABC7FF]">
      <span>© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
      <span>Portal Mahasiswa</span>
    </div>
  </footer>

  <script>
    (function() {
      function tick() {
        const now = new Date();
        document.getElementById('clock').textContent =
          String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
        document.getElementById('wc-date').textContent = now.toLocaleDateString('id-ID', {
          weekday: 'long',
          day: 'numeric',
          month: 'long',
          year: 'numeric'
        });
      }
      tick();
      setInterval(tick, 1000);
    })();
  </script>
</body>

</html>