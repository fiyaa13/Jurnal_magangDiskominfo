<?php

/**
 * Admin — Edit data akun mahasiswa / mentor
 *
 * @var array $user    baris tabel users
 * @var array $profil  baris mahasiswa_profiles / mentor_profiles (bisa kosong)
 * @var array $menu
 * @var array $errors  pesan validasi per kolom
 */
$isMahasiswa = $user['role'] === 'mahasiswa';
$batik       = base_url('images/batik.jpg');
$kembali     = base_url('admin/' . $user['role']);

// [name, label, nilai awal, type, placeholder]
$kolom = [
    ['name', 'Nama lengkap', $user['name'], 'text', ''],
    ['email', 'Email', $user['email'], 'email', 'nama@email.com'],
];

if ($isMahasiswa) {
    $kolom[] = ['nim', 'NIM', $profil['nim'] ?? '', 'text', 'Contoh: K3523015'];
    $kolom[] = ['asal_universitas', 'Asal universitas', $profil['asal_universitas'] ?? '', 'text', ''];
    $kolom[] = ['bidang_magang', 'Bidang magang', $profil['bidang_magang'] ?? '', 'text', ''];
    $kolom[] = ['periode_magang', 'Periode magang', $profil['periode_magang'] ?? '', 'text', 'Contoh: Oktober – Desember 2026'];
} else {
    $kolom[] = ['nip', 'NIP', $profil['nip'] ?? '', 'text', 'Hanya angka'];
    $kolom[] = ['jabatan', 'Jabatan', $profil['jabatan'] ?? '', 'text', ''];
    $kolom[] = ['bidang', 'Bidang', $profil['bidang'] ?? '', 'text', ''];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Akun — SIAMANG</title>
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

  <?= view('partials/admin_header', ['active' => $user['role'], 'stats' => ['tanpa_pembimbing' => $menu['mahasiswa'], 'mentor_menunggu' => $menu['mentor']]]) ?>

  <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-8 py-8 flex flex-col gap-6">

    <section class="relative overflow-hidden rounded-2xl bg-primary text-white p-8">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
      <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
      <div class="relative">
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Admin · Edit <?= $isMahasiswa ? 'Mahasiswa' : 'Mentor' ?></div>
        <h1 class="font-headline text-3xl font-bold"><?= esc($user['name']) ?></h1>
        <p class="max-w-prose">Perbaiki data akun yang salah diisi saat registrasi. Password tidak diubah di sini; gunakan tombol Reset di daftar akun.</p>
      </div>
    </section>

    <?php if (session()->getFlashdata('error')): ?>
      <div role="alert" class="rounded-xl bg-[#FFDAD6] text-[#93000A] p-4 text-sm"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>

    <?php if ($errors): ?>
      <div role="alert" class="rounded-xl bg-[#FFDAD6] text-[#93000A] p-4 text-sm">Periksa kembali isian yang ditandai merah.</div>
    <?php endif ?>

    <?php if (empty($profil)): ?>
      <div class="rounded-xl bg-amber-100 text-amber-900 p-4 text-sm">Akun ini belum punya data profil. Profil akan dibuat saat Anda menyimpan form ini.</div>
    <?php endif ?>

    <form method="post" action="<?= base_url('admin/akun/update/' . (int) $user['id']) ?>"
      class="rounded-2xl bg-white border border-line shadow-sm p-6 sm:p-8 grid gap-5 sm:grid-cols-2">
      <?= csrf_field() ?>

      <?php foreach ($kolom as [$nama, $label, $awal, $tipe, $contoh]): ?>
        <?php $salah = $errors[$nama] ?? null; ?>
        <div class="flex flex-col gap-1 <?= $nama === 'name' || $nama === 'email' ? 'sm:col-span-2' : '' ?>">
          <label for="<?= $nama ?>" class="text-sm font-semibold"><?= esc($label) ?></label>
          <input id="<?= $nama ?>" name="<?= $nama ?>" type="<?= $tipe ?>" required
            value="<?= esc(old($nama, $awal), 'attr') ?>" placeholder="<?= esc($contoh, 'attr') ?>"
            <?= $salah ? 'aria-invalid="true" aria-describedby="err-' . $nama . '"' : '' ?>
            class="rounded-xl border px-4 py-2 <?= $salah ? 'border-red-600 bg-red-50' : 'border-line bg-soft' ?>">
          <?php if ($salah): ?>
            <p id="err-<?= $nama ?>" class="text-xs text-red-700"><?= esc($salah) ?></p>
          <?php endif ?>
        </div>
      <?php endforeach ?>

      <div class="sm:col-span-2 flex flex-wrap justify-end gap-3 pt-2">
        <a href="<?= esc($kembali, 'attr') ?>" class="inline-flex items-center gap-1 rounded-full bg-soft border border-line px-5 py-2 font-semibold">
          <span class="material-symbols-outlined text-base">arrow_back</span>Batal
        </a>
        <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-primary text-white px-5 py-2 font-semibold">
          <span class="material-symbols-outlined text-base">save</span>Simpan perubahan
        </button>
      </div>
    </form>
  </main>

  <footer class="border-t border-[#0B4F9E] bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap justify-between gap-2 text-xs text-[#ABC7FF]">
      <span>© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
      <span>Portal Administrator</span>
    </div>
  </footer>
</body>

</html>
