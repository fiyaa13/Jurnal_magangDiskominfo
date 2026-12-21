<?php

/**
 * Edit Jurnal — SIAMANG
 *
 * @var array      $journal
 * @var int|null   $totalJurnal
 */
helper('user');
$displayName = current_user_display()['name'];
$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrBhchKDwn1imseFaYQy4xFGUInvnuycg89obldsLvEByoGpYs9cKe_k7I-JIaQ6IZXWItW6pgu7Sre0XhbMbYOyeo3Y5uzDmunLXsbvYR8xGN4wHEZa68cIB723NAO4CyATYhI5aKv3f8VH47f4akq1ADFUZVNH6YnL1yrnFq1fyOLbpLv-B8xbYk79PKYRCGrualvLjV2esWNJd5rGVr1LRwlOSTcdLwI2dwigL6-HwSdaGhQzjJN1eERVL2d25HpE';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Jurnal — SIAMANG</title>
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
          <?php if (isset($totalJurnal)): ?>
            <span class="min-w-5 h-5 px-1 grid place-items-center rounded-full bg-tint text-ink text-xs"><?= (int) $totalJurnal ?></span>
          <?php endif ?>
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

  <main class="flex-1 w-full px-4 sm:px-8 py-8">
    <section aria-label="Form Edit Jurnal" class="w-full max-w-2xl mx-auto rounded-2xl bg-white border border-line shadow-sm overflow-hidden">

      <header class="relative overflow-hidden bg-primary text-white p-8">
        <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
        <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
        <div class="relative">
          <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Edit E-Journal</div>
          <h1 class="font-headline text-3xl font-bold">Edit Jurnal</h1>
          <span class="inline-block mt-2 rounded-full bg-[#0B4F9E]/80 px-4 py-1 text-sm font-mono">Jurnal: <?= esc($journal['tanggal']) ?></span>
        </div>
      </header>

      <div class="p-6 sm:p-8 flex flex-col gap-6">
        <div role="note" class="rounded-xl bg-amber-100 text-amber-900 p-4 flex gap-2 text-sm">
          <span class="material-symbols-outlined text-base">info</span>
          <p><b>Perhatian:</b> Tanggal jurnal tidak dapat diubah. Kamu hanya bisa mengedit deskripsi dan foto bukti selama jurnal masih berstatus <b>pending</b>.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
          <div role="alert" class="rounded-xl bg-red-100 text-red-900 p-4 text-sm"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif ?>

        <form action="<?= base_url('journal/update/' . $journal['id']) ?>" method="post" enctype="multipart/form-data" class="flex flex-col gap-6">
          <?= csrf_field() ?>

          <div class="text-center text-xs font-semibold uppercase tracking-wider text-muted border-b border-line pb-2">Data Jurnal</div>

          <label class="flex flex-col gap-1 text-sm font-semibold">
            <span>Tanggal</span>
            <input id="tanggal" name="tanggal" type="date" readonly value="<?= esc($journal['tanggal'], 'attr') ?>"
              class="w-full rounded-xl bg-slate-200 border border-line px-4 py-2 font-normal text-muted cursor-not-allowed">
            <span class="text-xs font-normal text-muted">Tanggal tidak dapat diubah</span>
          </label>

          <label class="flex flex-col gap-1 text-sm font-semibold">
            <span>Deskripsi Kegiatan <span class="text-red-700">*</span></span>
            <textarea id="deskripsi" name="deskripsi" rows="5" required placeholder="Tuliskan kegiatan yang kamu lakukan hari ini secara detail..."
              class="w-full rounded-xl bg-soft border border-line px-4 py-2 font-normal"><?= esc(old('deskripsi') ?? $journal['deskripsi']) ?></textarea>
          </label>

          <div class="text-center text-xs font-semibold uppercase tracking-wider text-muted border-b border-line pb-2">Bukti Kegiatan</div>

          <?php if (! empty($journal['bukti'])): ?>
            <div class="flex flex-col gap-2">
              <span class="text-sm font-semibold">Foto Bukti Saat Ini</span>
              <div class="rounded-xl border border-line bg-soft overflow-hidden">
                <img src="<?= base_url('journal/bukti/' . (int) $journal['id']) ?>" alt="Bukti jurnal saat ini" class="w-full max-h-52 object-cover">
                <div class="px-4 py-2 text-xs text-muted break-all"><?= esc($journal['bukti']) ?> — Foto akan diganti jika kamu upload yang baru</div>
              </div>
            </div>
          <?php endif ?>

          <div class="flex flex-col gap-2">
            <label for="file-input" class="text-sm font-semibold">Ganti Foto Bukti <span class="font-normal text-muted">(opsional — kosongkan jika tidak ingin mengubah)</span></label>
            <div id="upload-zone" class="relative rounded-2xl border-2 border-dashed border-line bg-soft hover:border-primary p-8 text-center">
              <input id="file-input" name="bukti" type="file" accept="image/jpeg,image/jpg,image/png" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
              <span class="material-symbols-outlined w-12 h-12 mx-auto rounded-xl bg-tint grid place-items-center text-xl">upload</span>
              <p class="font-headline font-bold mt-2">Klik atau drag foto baru ke sini</p>
              <p class="text-sm text-muted">Format yang didukung: <b class="text-primary">JPG, JPEG, PNG</b> · Maks. 2MB</p>
            </div>

            <div id="preview-wrap" hidden class="rounded-xl border border-line bg-soft overflow-hidden">
              <img id="preview-img" alt="Pratinjau foto bukti" class="w-full max-h-52 object-cover">
              <div class="px-4 py-2 flex items-center justify-between gap-4 text-xs">
                <span id="preview-filename" class="text-muted break-all"></span>
                <button type="button" id="btn-clear-file" class="shrink-0 font-semibold text-red-700">Hapus pilihan</button>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm font-semibold">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-primary text-white py-2">
              <span class="material-symbols-outlined text-base">save</span>Simpan Perubahan
            </button>
            <a href="<?= base_url('journal') ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-soft border border-line py-2">
              <span class="material-symbols-outlined text-base">arrow_back</span>Batal
            </a>
          </div>
        </form>
      </div>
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
      const input = document.getElementById('file-input');
      const wrap = document.getElementById('preview-wrap');
      const img = document.getElementById('preview-img');

      function clearFile() {
        input.value = '';
        img.removeAttribute('src');
        wrap.hidden = true;
      }

      input.addEventListener('change', function() {
        const file = input.files[0];
        if (!file) return clearFile();

        let error = '';
        if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) error = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
        else if (file.size > 2 * 1024 * 1024) error = 'Ukuran file terlalu besar. Maksimal 2MB.';
        if (error) {
          alert(error);
          return clearFile();
        }

        const reader = new FileReader();
        reader.onload = function(e) {
          img.src = e.target.result;
          document.getElementById('preview-filename').textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
          wrap.hidden = false;
        };
        reader.readAsDataURL(file);
      });

      document.getElementById('btn-clear-file').addEventListener('click', clearFile);
    })();
  </script>
</body>

</html>