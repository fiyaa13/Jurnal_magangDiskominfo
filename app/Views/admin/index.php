<?php

/**
 * Admin — Ringkasan
 *
 * @var array $stats
 * @var array $mentorMenunggu
 * @var array $menu
 */
$s      = $stats;
$jurnal = $s['jurnal'];
$total  = max(1, $s['jurnal_total']);
$persen = static fn(int $n) => round($n / $total * 100, 1);
$tugas  = $s['mentor_menunggu'] + $s['tanpa_pembimbing'];
$batik  = 'https://lh3.googleusercontent.com/aida/ALJJyrAZ_rR85xlRoR3xYCLP1dViiesQ1Q43f49bwXZOjYkEaRz2ppunjA1bPapbjDnVK7te-E2155Ho-P1qXvz7v-uN-XnbzJ8Dkx-7lzjIoJ4bBl_N_-I2RklYZKVQuP3UM1STcm8aZO4qElPnsLnmlxlpSzrCxrmFKm5uzKAm-wi33skEcyFOugk5rHgI6Q75gfxwB3BSESY6odDiAK2RSfa2SdSCOhi1GRI7VnUFbM2FjmlhBYKVQcHdLDFhI_Rbdog1';

// label, nilai, ikon, keterangan, tujuan, warna kartu
$kartu = [
  ['Mahasiswa', $s['mahasiswa'], 'school', 'Peserta terdaftar', 'admin/mahasiswa', 'bg-primary text-white'],
  ['Mentor Aktif', $s['mentor_aktif'], 'supervisor_account', 'Siap membimbing', 'admin/mentor', 'bg-white border border-line'],
  [
    'Mentor Menunggu Verifikasi',
    $s['mentor_menunggu'],
    'pending_actions',
    'Perlu ditinjau',
    'admin/mentor',
    $s['mentor_menunggu'] > 0 ? 'bg-amber-100 text-amber-900' : 'bg-white border border-line'
  ],
  [
    'Belum Ada Pembimbing',
    $s['tanpa_pembimbing'],
    'person_off',
    'Segera tetapkan',
    'admin/mahasiswa',
    $s['tanpa_pembimbing'] > 0 ? 'bg-red-100 text-red-900' : 'bg-white border border-line'
  ],
];
$status = [
  ['Disetujui', (int) $jurnal['approved'], 'bg-green-800', 'bg-green-100 text-green-900'],
  ['Menunggu', (int) $jurnal['pending'], 'bg-amber-600', 'bg-amber-100 text-amber-900'],
  ['Ditolak', (int) $jurnal['rejected'], 'bg-red-700', 'bg-red-100 text-red-900'],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — SIAMANG</title>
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
    /* untuk pesan dari partials/admin_flash */
    .flash {
      display: flex;
      gap: 8px;
      padding: 12px 16px;
      border-radius: 12px;
      font-size: 14px;
    }

    .flash svg {
      width: 18px;
      height: 18px;
      flex-shrink: 0;
      fill: none;
      stroke: currentColor;
      stroke-width: 2;
    }

    .flash-success {
      background: #D9F9DA;
      color: #00210B;
    }

    .flash-error {
      background: #FFDAD6;
      color: #93000A;
    }
  </style>
</head>

<body class="bg-[#DFE2EF] text-ink font-body antialiased min-h-screen flex flex-col">

  <?= view('partials/admin_header', ['active' => 'ringkasan', 'stats' => $s]) ?>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 flex flex-col gap-8">

    <section class="relative overflow-hidden rounded-2xl bg-primary text-white p-8 flex flex-wrap items-center justify-between gap-4">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
      <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
      <div class="relative">
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Admin · Portal Jurnal Magang</div>
        <h1 class="font-headline text-3xl font-bold">Ringkasan Sistem</h1>
        <p>Pantau akun, pembimbing, dan jurnal seluruh peserta magang.</p>
      </div>
      <?php if ($tugas > 0): ?>
        <span class="relative inline-flex items-center gap-2 rounded-full bg-amber-100 text-amber-900 px-4 py-2 text-sm font-semibold">
          <span class="material-symbols-outlined text-base">notifications_active</span><?= $tugas ?> tugas perlu perhatian
        </span>
      <?php endif ?>
    </section>

    <?= view('partials/admin_flash') ?>

    <section aria-label="Metrik Utama" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($kartu as [$label, $nilai, $ikon, $ket, $path, $warna]): ?>
        <a href="<?= base_url($path) ?>" class="relative overflow-hidden rounded-2xl p-6 shadow-sm flex flex-col justify-between gap-4 <?= $warna ?>">
          <?php if ($label === 'Mahasiswa'): ?>
            <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-0 w-full h-full object-cover object-left opacity-20 pointer-events-none">
          <?php endif ?>
          <div class="relative flex items-center justify-between gap-2">
            <h2 class="text-xs font-semibold uppercase tracking-wider"><?= $label ?></h2>
            <span class="material-symbols-outlined w-9 h-9 shrink-0 rounded-full bg-white text-primary grid place-items-center text-base"><?= $ikon ?></span>
          </div>
          <div class="relative flex items-baseline justify-between gap-2">
            <span class="font-headline text-4xl font-bold"><?= (int) $nilai ?></span>
            <span class="text-xs"><?= $ket ?></span>
          </div>
        </a>
      <?php endforeach ?>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">

      <article class="rounded-2xl bg-white border border-line p-6 shadow-sm flex flex-col gap-4">
        <header class="flex items-center justify-between gap-4">
          <div>
            <h2 class="font-headline text-xl font-bold">Mentor Menunggu Verifikasi</h2>
            <p class="text-sm text-muted">Tinjau pendaftar mentor sebelum mengaktifkan akses.</p>
          </div>
          <span class="shrink-0 rounded-full bg-amber-100 text-amber-900 px-2 py-1 text-xs font-semibold"><?= count($mentorMenunggu) ?> menunggu</span>
        </header>

        <?php if (empty($mentorMenunggu)): ?>
          <div class="rounded-xl bg-soft p-6 text-center text-sm">
            <b class="block">Tidak ada pendaftaran baru</b>
            Semua akun mentor sudah diverifikasi.
          </div>
        <?php endif ?>

        <?php foreach (array_slice($mentorMenunggu, 0, 5) as $m): ?>
          <div class="rounded-xl bg-soft border border-line p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
              <span class="w-11 h-11 rounded-full bg-primary text-white grid place-items-center font-semibold"><?= esc(mb_strtoupper(mb_substr($m['name'], 0, 1))) ?></span>
              <div class="text-sm text-muted">
                <h3 class="font-headline text-base font-bold text-ink"><?= esc($m['name']) ?></h3>
                <p>NIP <?= esc($m['nip'] ?? '—') ?> · <?= esc($m['jabatan'] ?? '—') ?> · <?= esc($m['bidang'] ?? '—') ?></p>
                <p><?= esc($m['email']) ?></p>
              </div>
            </div>
            <div class="flex gap-2">
              <form method="post" action="<?= base_url('admin/mentor/verifikasi/' . (int) $m['id']) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-green-800 text-white px-4 py-2 text-sm font-semibold">
                  <span class="material-symbols-outlined text-base">check</span>Setujui
                </button>
              </form>
              <form method="post" action="<?= base_url('admin/akun/hapus/' . (int) $m['id']) ?>"
                data-confirm="Tolak dan hapus pendaftaran mentor <?= esc($m['name'], 'attr') ?>?">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-white border border-line text-red-700 px-4 py-2 text-sm font-semibold">
                  <span class="material-symbols-outlined text-base">close</span>Tolak
                </button>
              </form>
            </div>
          </div>
        <?php endforeach ?>

        <footer class="mt-auto pt-4 border-t border-line flex flex-wrap items-center justify-between gap-2 text-sm">
          <span class="text-muted">Kelola seluruh daftar mentor aktif dan pendaftar baru.</span>
          <a href="<?= base_url('admin/mentor') ?>" class="font-semibold text-primary hover:underline">
            <?= count($mentorMenunggu) > 5 ? 'Lihat ' . (count($mentorMenunggu) - 5) . ' lainnya' : 'Lihat Mentor' ?> →
          </a>
        </footer>
      </article>

      <article class="rounded-2xl bg-white border border-line p-6 shadow-sm flex flex-col gap-4">
        <header class="flex items-center justify-between gap-4">
          <div>
            <h2 class="font-headline text-xl font-bold">Jurnal Seluruh Peserta</h2>
            <p class="text-sm text-muted">Distribusi status validasi jurnal magang saat ini.</p>
          </div>
          <div class="text-right shrink-0">
            <div class="font-headline text-3xl font-bold"><?= (int) $s['jurnal_total'] ?></div>
            <div class="text-xs text-muted">jurnal diajukan</div>
          </div>
        </header>

        <div class="h-3.5 rounded-full bg-soft overflow-hidden flex" role="img" aria-label="Komposisi status jurnal">
          <?php foreach ($status as [$label, $n, $bar, $pil]): ?>
            <span class="<?= $bar ?>" style="width: <?= $persen($n) ?>%"></span>
          <?php endforeach ?>
        </div>
        <div class="flex flex-wrap gap-2">
          <?php foreach ($status as [$label, $n, $bar, $pil]): ?>
            <span class="rounded-full px-4 py-1 text-xs font-semibold <?= $pil ?>"><?= $label ?> <?= $n ?></span>
          <?php endforeach ?>
        </div>

        <?php if ($s['tanpa_pembimbing'] > 0): ?>
          <div role="alert" class="rounded-xl bg-red-100 text-red-900 p-4 text-sm">
            <?= (int) $s['tanpa_pembimbing'] ?> mahasiswa belum punya pembimbing, jadi jurnalnya belum bisa divalidasi mentor.
            <a href="<?= base_url('admin/mahasiswa') ?>" class="font-semibold underline">Atur pembimbing</a>
          </div>
        <?php endif ?>

        <footer class="mt-auto pt-4 border-t border-line flex flex-wrap items-center justify-between gap-2 text-sm">
          <span class="text-muted">Tetapkan mentor agar validasi jurnal berjalan lancar.</span>
          <a href="<?= base_url('admin/mahasiswa') ?>" class="font-semibold text-primary hover:underline">Atur di Mahasiswa →</a>
        </footer>
      </article>
    </section>
  </main>

  <footer class="border-t border-[#0B4F9E] bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap justify-between gap-2 text-xs text-[#ABC7FF]">
      <span>© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
      <span>Portal Administrator</span>
    </div>
  </footer>

  <script>
    // Konfirmasi sebelum menolak (menggantikan js/admin.js di halaman ini)
    document.querySelectorAll('form[data-confirm]').forEach(function(form) {
      form.addEventListener('submit', function(e) {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
      });
    });
  </script>
</body>

</html>