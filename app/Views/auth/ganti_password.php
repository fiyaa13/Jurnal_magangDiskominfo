<?php

/**
 * Ganti password wajib setelah password direset admin (semua peran)
 *
 * @var bool  $wajib   selalu true (halaman hanya terbuka setelah reset)
 * @var array $errors  pesan validasi per kolom
 */
$batik = base_url('images/batik.jpg');
$info  = session()->getFlashdata('info');

$kolom = [
    ['password_lama', $wajib ? 'Password sementara dari admin' : 'Password saat ini', 'current-password'],
    ['password_baru', 'Password baru (minimal 8 karakter)', 'new-password'],
    ['konfirmasi_password', 'Ulangi password baru', 'new-password'],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ganti Password — SIAMANG</title>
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
</head>

<body class="bg-[#DFE2EF] text-ink font-body antialiased min-h-screen flex flex-col">

  <header class="bg-white border-b border-line">
    <div class="max-w-3xl mx-auto px-4 sm:px-8 py-4 flex items-center justify-between gap-4">
      <div class="font-headline text-xl font-bold text-primary">SIAMANG</div>
      <div class="flex gap-2">
        <?php if (! $wajib): ?>
          <a href="<?= base_url('dashboard') ?>" class="inline-flex items-center gap-2 rounded-full bg-soft border border-line px-4 py-2 text-sm font-semibold">
            <span class="material-symbols-outlined text-base">arrow_back</span>Dashboard
          </a>
        <?php endif ?>
        <a href="<?= base_url('logout') ?>" class="inline-flex items-center gap-2 rounded-full bg-soft border border-line px-4 py-2 text-sm font-semibold">
          <span class="material-symbols-outlined text-base">logout</span>Logout
        </a>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-8 py-8 flex flex-col gap-6">

    <section class="relative overflow-hidden rounded-2xl bg-primary text-white p-8">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
      <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
      <div class="relative">
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Keamanan Akun</div>
        <h1 class="font-headline text-3xl font-bold">Ganti Password</h1>
        <p class="max-w-prose">
          <?= $wajib
            ? 'Password Anda baru saja direset oleh admin. Buat password baru yang hanya Anda ketahui sebelum melanjutkan.'
            : 'Gunakan password minimal 8 karakter yang tidak dipakai di akun lain.' ?>
        </p>
      </div>
    </section>

    <?php if ($info): ?>
      <div role="status" class="rounded-xl bg-amber-100 text-amber-900 p-4 text-sm"><?= esc($info) ?></div>
    <?php endif ?>

    <form method="post" action="<?= base_url('password') ?>" class="rounded-2xl bg-white border border-line shadow-sm p-6 sm:p-8 flex flex-col gap-5">
      <?= csrf_field() ?>

      <?php foreach ($kolom as [$nama, $label, $auto]): ?>
        <?php $salah = $errors[$nama] ?? null; ?>
        <div class="flex flex-col gap-1">
          <label for="<?= $nama ?>" class="text-sm font-semibold"><?= esc($label) ?></label>
          <input id="<?= $nama ?>" name="<?= $nama ?>" type="password" required autocomplete="<?= $auto ?>"
            <?= $nama !== 'password_lama' ? 'minlength="8"' : '' ?>
            <?= $salah ? 'aria-invalid="true" aria-describedby="err-' . $nama . '"' : '' ?>
            class="rounded-xl border px-4 py-2 <?= $salah ? 'border-red-600 bg-red-50' : 'border-line bg-soft' ?>">
          <?php if ($salah): ?>
            <p id="err-<?= $nama ?>" class="text-xs text-red-700"><?= esc($salah) ?></p>
          <?php endif ?>
        </div>
      <?php endforeach ?>

      <label class="inline-flex items-center gap-2 text-sm text-muted">
        <input type="checkbox" id="lihat" class="rounded border-line"> Tampilkan password
      </label>

      <div class="flex justify-end pt-2">
        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-primary text-white px-5 py-2 font-semibold">
          <span class="material-symbols-outlined text-base">key</span>Simpan password baru
        </button>
      </div>
    </form>
  </main>

  <script>
    document.getElementById('lihat').addEventListener('change', function () {
      document.querySelectorAll('input[name^="password"], input[name="konfirmasi_password"]').forEach(function (i) {
        i.type = this.checked ? 'text' : 'password';
      }, this);
    });
  </script>
  <script src="<?= base_url('js/ui-effects.js') ?>" defer></script>
</body>

</html>
