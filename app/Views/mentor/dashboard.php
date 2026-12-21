<?php

/**
 * Dashboard Mentor — SIAMANG
 *
 * @var array|null $mentorProfile
 * @var array      $mahasiswa
 * @var array      $stats
 */
helper('user');
$displayName   = current_user_display()['name'];
$mentorProfile = $mentorProfile ?? null;
$mahasiswa     = $mahasiswa ?? [];
$stats         = ($stats ?? []) + ['pending' => 0, 'total' => 0, 'approved' => 0, 'rejected' => 0, 'mhs_pending' => 0];

$namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tglPendek = static function (?string $tgl) use ($namaBulan): string {
  $ts = $tgl ? strtotime($tgl) : false;
  return $ts ? date('j', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts) : '';
};
$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrDWrDiklLqr_66MHz6gpNQiJHn2sxJfEQDtNK7If-MhevqHsGXKXVadySpi20NzapEOQenM6iGd5E82Z7sDz53NyNAXwIPUxQg9cAT65VAsjcmH5QLW__w3_UzIzI8_oT-8YwhPg8vz85sdM1EW4DpCEeZO1raVZDPpaY06JsL1KC--Wzf0R7Tf7MKJJp_PosYArKksVQlFdxhlj2xq1nDP2L3Wx0b5yOhxab5XV71WV2zQTbUByM8tHejlJvXpx0Ru';

// label, nilai, ikon, warna kartu
$kartu = [
  ['Menunggu Persetujuan', $stats['pending'], 'schedule', $stats['pending'] > 0 ? 'bg-amber-100 text-amber-900' : 'bg-white border border-line'],
  ['Total Diajukan', $stats['total'], 'description', 'bg-primary text-white'],
  ['Disetujui', $stats['approved'], 'check_circle', 'bg-white border border-line'],
  ['Ditolak', $stats['rejected'], 'cancel', 'bg-white border border-line'],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Mentor — SIAMANG</title>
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
        <span class="hidden sm:block border-l border-line pl-4 ml-2 text-sm font-semibold text-muted">Dashboard Mentor</span>
      </div>
      <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 rounded-full bg-soft border border-line p-1 pr-4">
          <span class="w-8 h-8 rounded-full bg-primary text-white grid place-items-center text-sm font-semibold"><?= esc(name_initials($displayName)) ?></span>
          <span class="text-sm font-semibold"><?= esc($displayName) ?></span>
        </div>
        <!-- Cocokkan dengan cara logout di partials/topbar -->
        <a href="<?= base_url('logout') ?>" class="inline-flex items-center gap-2 rounded-full bg-soft border border-line px-4 py-2 text-sm font-semibold">
          <span class="material-symbols-outlined text-base">logout</span>Logout
        </a>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 flex flex-col gap-6">

    <section class="relative overflow-hidden rounded-2xl bg-primary text-white p-8 flex flex-wrap items-center justify-between gap-4">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
      <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
      <div class="relative">
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Dashboard Mentor · Portal Jurnal Magang</div>
        <h1 class="font-headline text-3xl font-bold">Halo, <?= esc($displayName) ?></h1>
        <p>Pantau dan setujui jurnal kegiatan mahasiswa magang.</p>
      </div>
      <?php if ($stats['pending'] > 0): ?>
        <span class="relative inline-flex items-center gap-2 rounded-full bg-amber-100 text-amber-900 px-4 py-2 text-sm font-semibold">
          <span class="material-symbols-outlined text-base">notifications_active</span><?= (int) $stats['pending'] ?> jurnal butuh persetujuan
        </span>
      <?php endif ?>
    </section>

    <section aria-label="Biodata Mentor" class="rounded-2xl bg-white border border-line p-6 shadow-sm flex flex-col gap-4">
      <h2 class="font-headline font-bold">Biodata Mentor</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach (['Nama Lengkap' => $displayName, 'NIP' => $mentorProfile['nip'] ?? '-', 'Jabatan' => $mentorProfile['jabatan'] ?? '-', 'Bidang' => $mentorProfile['bidang'] ?? '-'] as $label => $isi): ?>
          <div class="rounded-xl bg-soft border border-line px-4 py-2">
            <div class="text-xs font-semibold uppercase tracking-wider text-muted"><?= $label ?></div>
            <div class="font-headline font-bold"><?= esc($isi) ?></div>
          </div>
        <?php endforeach ?>
      </div>
    </section>

    <?php if ($stats['pending'] > 0): ?>
      <section role="status" class="rounded-2xl bg-amber-100 text-amber-900 p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="font-headline font-bold"><?= (int) $stats['pending'] ?> jurnal butuh persetujuan kamu</h2>
          <p class="text-sm">Diajukan oleh <?= (int) $stats['mhs_pending'] ?> mahasiswa dan masih berstatus menunggu.</p>
        </div>
        <button type="button" data-show-pending class="rounded-full bg-[#9A3412] text-white px-6 py-2 text-sm font-semibold">Tampilkan mahasiswanya</button>
      </section>
    <?php else: ?>
      <div class="rounded-2xl bg-green-100 text-green-900 p-4 text-sm">Semua jurnal sudah ditinjau. Tidak ada yang menunggu persetujuan.</div>
    <?php endif ?>

    <section aria-label="Statistik Jurnal" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($kartu as [$label, $nilai, $ikon, $warna]): ?>
        <article class="relative overflow-hidden rounded-2xl p-6 shadow-sm <?= $warna ?>">
          <?php if ($label === 'Total Diajukan'): ?>
            <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-0 w-full h-full object-cover object-left opacity-20">
          <?php endif ?>
          <div class="relative flex items-center justify-between gap-2">
            <h2 class="text-xs font-semibold uppercase tracking-wider"><?= $label ?></h2>
            <span class="material-symbols-outlined w-9 h-9 shrink-0 rounded-full bg-white text-primary grid place-items-center text-base"><?= $ikon ?></span>
          </div>
          <div class="relative mt-4 flex items-baseline justify-between">
            <span class="font-headline text-4xl font-bold"><?= (int) $nilai ?></span><span class="text-xs">jurnal</span>
          </div>
        </article>
      <?php endforeach ?>
    </section>

    <section id="daftar-mahasiswa" class="rounded-2xl bg-white border border-line p-6 shadow-sm flex flex-col gap-4">
      <header class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="font-headline font-bold">Mahasiswa Bimbingan</h2>
        <span id="mhs-count" class="rounded-full bg-tint px-4 py-1 text-sm font-semibold"><?= count($mahasiswa) ?> mahasiswa</span>
      </header>

      <?php if (empty($mahasiswa)): ?>
        <div class="rounded-xl bg-soft p-8 text-center text-sm">
          <b class="block">Belum ada mahasiswa bimbingan</b>
          Admin akan menentukan mahasiswa yang kamu bimbing. Setelah itu mereka muncul di sini.
        </div>
      <?php else: ?>
        <div class="flex flex-wrap items-center justify-between gap-4">
          <input id="search" type="search" autocomplete="off" aria-label="Cari nama atau NIM mahasiswa" placeholder="Cari nama atau NIM mahasiswa..."
            class="flex-1 min-w-64 rounded-full bg-soft border border-line px-5 py-2 text-sm">
          <div class="inline-flex gap-1 rounded-full bg-soft border border-line p-1 text-sm font-semibold">
            <button type="button" data-filter="all" aria-pressed="true" class="rounded-full px-4 py-1 aria-pressed:bg-primary aria-pressed:text-white">Semua</button>
            <button type="button" data-filter="pending" aria-pressed="false" class="rounded-full px-4 py-1 aria-pressed:bg-primary aria-pressed:text-white">Perlu persetujuan <?= (int) $stats['mhs_pending'] ?></button>
          </div>
        </div>

        <ul class="flex flex-col gap-4">
          <?php foreach ($mahasiswa as $mhs): ?>
            <?php
            $pending = (int) ($mhs['total_pending'] ?? 0);
            $total   = (int) ($mhs['total_jurnal'] ?? 0);
            $nama    = $mhs['name'] ?? '-';
            $nim     = $mhs['nim'] ?? '';
            ?>
            <li data-row data-pending="<?= $pending ?>" data-search="<?= esc(mb_strtolower($nama . ' ' . $nim), 'attr') ?>"
              class="rounded-xl bg-soft border <?= $pending > 0 ? 'border-[#9A3412]' : 'border-line' ?> p-4 flex flex-wrap items-center justify-between gap-4">
              <div class="flex items-center gap-4">
                <span class="w-11 h-11 rounded-full grid place-items-center font-semibold <?= $pending > 0 ? 'bg-primary text-white' : 'bg-tint' ?>"><?= esc(name_initials($nama)) ?></span>
                <div class="text-sm text-muted">
                  <div><b class="font-headline text-base text-ink"><?= esc($nama) ?></b> <span class="font-mono">NIM <?= esc($nim !== '' ? $nim : '—') ?></span></div>
                  <div class="flex flex-wrap items-center gap-2">
                    <span><?= $total ?> jurnal</span>
                    <?php if ($pending > 0): ?>
                      <span class="rounded-full bg-amber-100 text-amber-900 px-2 text-xs font-semibold"><?= $pending ?> menunggu</span>
                      <?php if (! empty($mhs['pending_terakhir'])): ?>
                        <span class="text-xs">terbaru <?= $tglPendek($mhs['pending_terakhir']) ?></span>
                      <?php endif ?>
                    <?php elseif ($total > 0): ?>
                      <span class="rounded-full bg-green-100 text-green-900 px-2 text-xs font-semibold">Semua sudah ditinjau</span>
                    <?php endif ?>
                  </div>
                </div>
              </div>
              <a href="<?= base_url('mentor/journal?user_id=' . (int) $mhs['id']) ?>"
                class="inline-flex items-center gap-2 rounded-full text-white px-6 py-2 text-sm font-semibold <?= $pending > 0 ? 'bg-[#9A3412]' : 'bg-primary' ?>">
                <span class="material-symbols-outlined text-base">visibility</span><?= $pending > 0 ? 'Tinjau Jurnal' : 'Lihat Jurnal' ?>
              </a>
            </li>
          <?php endforeach ?>
        </ul>

        <div id="no-result" hidden class="rounded-xl bg-soft p-8 text-center text-sm">
          <b class="block">Tidak ada yang cocok</b>Coba kata kunci nama atau NIM lain.
        </div>
      <?php endif ?>
    </section>
  </main>

  <footer class="border-t border-[#0B4F9E] bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap justify-between gap-2 text-xs text-[#ABC7FF]">
      <span>© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
      <span>Portal Pembimbing Lapangan</span>
    </div>
  </footer>

  <script>
    (function() {
      const search = document.getElementById('search');
      if (!search) return;
      const tabs = document.querySelectorAll('[data-filter]');
      const rows = document.querySelectorAll('[data-row]');
      let filter = 'all';

      function apply() {
        const q = search.value.trim().toLowerCase();
        let n = 0;
        rows.forEach(function(row) {
          const show = (filter === 'all' || Number(row.dataset.pending) > 0) && row.dataset.search.includes(q);
          row.hidden = !show;
          if (show) n++;
        });
        document.getElementById('mhs-count').textContent =
          (q || filter !== 'all') ? n + ' dari ' + rows.length + ' mahasiswa' : rows.length + ' mahasiswa';
        document.getElementById('no-result').hidden = n > 0;
      }

      function setFilter(value) {
        filter = value;
        tabs.forEach(function(t) {
          t.setAttribute('aria-pressed', t.dataset.filter === value);
        });
        apply();
      }

      search.addEventListener('input', apply);
      tabs.forEach(function(t) {
        t.addEventListener('click', function() {
          setFilter(t.dataset.filter);
        });
      });

      const show = document.querySelector('[data-show-pending]');
      if (show) show.addEventListener('click', function() {
        setFilter('pending');
        document.getElementById('daftar-mahasiswa').scrollIntoView({
          behavior: 'smooth'
        });
      });
    })();
  </script>
</body>

</html>