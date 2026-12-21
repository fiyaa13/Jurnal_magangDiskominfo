<?php

/**
 * E-Journal Harian (daftar jurnal) — SIAMANG
 *
 * @var array|null $profile
 * @var array      $journals
 * @var int        $totalJurnal
 * @var int        $totalPending
 * @var int        $totalApproved
 * @var int        $totalRejected
 */
helper('user');
$displayName = current_user_display()['name'];

$journals      = $journals ?? [];
$totalJurnal   = $totalJurnal ?? 0;
$totalPending  = $totalPending ?? 0;
$totalApproved = $totalApproved ?? 0;
$totalRejected = $totalRejected ?? 0;

$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrBhchKDwn1imseFaYQy4xFGUInvnuycg89obldsLvEByoGpYs9cKe_k7I-JIaQ6IZXWItW6pgu7Sre0XhbMbYOyeo3Y5uzDmunLXsbvYR8xGN4wHEZa68cIB723NAO4CyATYhI5aKv3f8VH47f4akq1ADFUZVNH6YnL1yrnFq1fyOLbpLv-B8xbYk79PKYRCGrualvLjV2esWNJd5rGVr1LRwlOSTcdLwI2dwigL6-HwSdaGhQzjJN1eERVL2d25HpE';

$kartu = [
  ['Total Jurnal', $totalJurnal, 'entri', 'bg-primary text-white'],
  ['Pending', $totalPending, 'jurnal', 'bg-white border border-line'],
  ['Disetujui', $totalApproved, 'jurnal', 'bg-white border border-line'],
  ['Ditolak', $totalRejected, 'jurnal', 'bg-white border border-line'],
];
$statusInfo = [
  'approved' => ['Disetujui', 'check_circle', 'bg-green-100 text-green-900'],
  'rejected' => ['Ditolak', 'cancel', 'bg-red-100 text-red-900'],
  'pending'  => ['Menunggu', 'schedule', 'bg-amber-100 text-amber-900'],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Journal Harian — SIAMANG</title>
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
        <a href="<?= base_url('dashboard') ?>" class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-muted">
          <span class="material-symbols-outlined text-base">dashboard</span>Dashboard
        </a>
        <a href="<?= base_url('journal') ?>" aria-current="page" class="inline-flex items-center gap-2 rounded-full px-4 py-2 bg-primary text-white">
          <span class="material-symbols-outlined text-base">description</span>E-Journal Harian
          <span class="min-w-5 h-5 px-1 grid place-items-center rounded-full bg-tint text-ink text-xs"><?= (int) $totalJurnal ?></span>
        </a>
      </nav>
      <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 rounded-full bg-soft border border-line p-1 pr-4">
          <span class="w-8 h-8 rounded-full bg-primary text-white grid place-items-center text-sm font-semibold"><?= esc(name_initials($displayName)) ?></span>
          <span class="text-sm font-semibold"><?= esc($displayName) ?></span>
        </div>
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
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">E-Journal Magang</div>
        <h1 class="font-headline text-3xl font-bold">Jurnal Magang Saya</h1>
        <p>Catatan kegiatan magang harian kamu</p>
      </div>
      <a href="<?= base_url('journal/create') ?>" class="relative inline-flex items-center gap-2 rounded-full bg-white text-primary px-6 py-2 text-sm font-semibold">
        <span class="material-symbols-outlined text-base">add</span>Tambah Jurnal
      </a>
    </section>

    <?php foreach (['success' => 'bg-green-100 text-green-900', 'error' => 'bg-red-100 text-red-900'] as $key => $kelas): ?>
      <?php if (session()->getFlashdata($key)): ?>
        <div role="alert" class="rounded-xl p-4 text-sm <?= $kelas ?>"><?= esc(session()->getFlashdata($key)) ?></div>
      <?php endif ?>
    <?php endforeach ?>

    <section aria-label="Statistik Jurnal" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($kartu as [$label, $nilai, $satuan, $gaya]): ?>
        <article class="relative overflow-hidden rounded-2xl p-6 shadow-sm <?= $gaya ?>">
          <?php if ($label === 'Total Jurnal'): ?>
            <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-0 w-full h-full object-cover object-left opacity-20">
          <?php endif ?>
          <h2 class="relative text-xs font-semibold uppercase tracking-wider"><?= $label ?></h2>
          <p class="relative mt-4"><span class="font-headline text-4xl font-bold"><?= (int) $nilai ?></span> <span class="text-xs"><?= $satuan ?></span></p>
        </article>
      <?php endforeach ?>
    </section>

    <section aria-label="Daftar Jurnal Kegiatan" class="rounded-2xl bg-white border border-line shadow-sm overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-primary text-white text-xs uppercase tracking-wider">
          <tr>
            <?php foreach (['Tanggal', 'Deskripsi Kegiatan', 'Status', 'Catatan Mentor', 'Aksi'] as $judul): ?>
              <th scope="col" class="px-6 py-4 whitespace-nowrap"><?= $judul ?></th>
            <?php endforeach ?>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">
          <?php foreach ($journals as $j): ?>
            <?php [$teks, $ikon, $warna] = $statusInfo[$j['status']] ?? $statusInfo['pending']; ?>
            <tr class="hover:bg-soft">
              <td class="px-6 py-4 font-mono whitespace-nowrap"><?= esc($j['tanggal']) ?></td>
              <td class="px-6 py-4 min-w-64 break-words"><?= esc($j['deskripsi']) ?></td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center gap-1 rounded-full px-4 py-1 text-xs font-semibold <?= $warna ?>">
                  <span class="material-symbols-outlined text-sm"><?= $ikon ?></span><?= $teks ?>
                </span>
              </td>
              <td class="px-6 py-4 text-muted break-words"><?= ! empty($j['mentor_note']) ? esc($j['mentor_note']) : '—' ?></td>
              <td class="px-6 py-4 whitespace-nowrap">
                <?php if ($j['status'] === 'pending'): ?>
                  <a href="<?= base_url('journal/edit/' . $j['id']) ?>" class="inline-flex items-center gap-1 rounded-full bg-tint px-4 py-1 text-xs font-semibold">
                    <span class="material-symbols-outlined text-sm">edit</span>Edit
                  </a>
                  <a href="<?= base_url('journal/delete/' . $j['id']) ?>" onclick="return confirm('Yakin hapus jurnal ini?')"
                    class="inline-flex items-center gap-1 rounded-full bg-red-100 text-red-900 px-4 py-1 text-xs font-semibold">
                    <span class="material-symbols-outlined text-sm">delete</span>Hapus
                  </a>
                <?php else: ?>
                  <span class="inline-flex items-center gap-1 text-xs text-muted">
                    <span class="material-symbols-outlined text-sm">lock</span><?= $j['status'] === 'approved' ? 'Sudah disetujui' : 'Sudah ditolak' ?>
                  </span>
                <?php endif ?>
              </td>
            </tr>
          <?php endforeach ?>
          <?php if (empty($journals)): ?>
            <tr>
              <td colspan="5" class="p-8 text-center"><b class="block">Belum ada jurnal</b>Klik “Tambah Jurnal” untuk menulis kegiatan hari ini</td>
            </tr>
          <?php endif ?>
        </tbody>
      </table>
    </section>

    <div class="flex flex-wrap gap-4 text-sm font-semibold">
      <a href="<?= base_url('journal/download/pdf') ?>" class="inline-flex items-center gap-2 rounded-full bg-white border border-line px-6 py-2">
        <span class="material-symbols-outlined text-base">download</span>Download Jurnal (PDF)
      </a>
      <a href="<?= base_url('dashboard') ?>" class="inline-flex items-center gap-2 rounded-full bg-white border border-line px-6 py-2">
        <span class="material-symbols-outlined text-base">arrow_back</span>Kembali ke Dashboard
      </a>
    </div>
  </main>

  <footer class="border-t border-[#0B4F9E] bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap justify-between gap-2 text-xs text-[#ABC7FF]">
      <span>© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
      <span>Portal Mahasiswa</span>
    </div>
  </footer>

</body>

</html>