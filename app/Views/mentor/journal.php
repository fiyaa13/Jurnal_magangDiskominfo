<?php

/**
 * Validasi Jurnal Mahasiswa (mentor) — SIAMANG
 *
 * @var array $journals id, nama_mahasiswa, tanggal, deskripsi, bukti, status, mentor_note
 */
helper('user');
$displayName = current_user_display()['name'];
$journals    = $journals ?? [];

// Jurnal yang menunggu ditampilkan paling atas
usort($journals, static fn($a, $b) => ($b['status'] === 'pending') <=> ($a['status'] === 'pending'));

$jumlah = ['pending' => 0, 'all' => count($journals), 'approved' => 0, 'rejected' => 0];
foreach ($journals as $j) {
  if (isset($jumlah[$j['status']])) {
    $jumlah[$j['status']]++;
  }
}
$awal          = $jumlah['pending'] > 0 ? 'pending' : 'all';
$namaList      = array_values(array_unique(array_column($journals, 'nama_mahasiswa')));
$satuMahasiswa = count($namaList) === 1 ? $namaList[0] : null;

$namaHari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$labelTab  = ['pending' => 'Menunggu', 'all' => 'Semua', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
$warna     = ['pending' => 'bg-amber-100 text-amber-900', 'approved' => 'bg-green-100 text-green-900', 'rejected' => 'bg-red-100 text-red-900'];
$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrDWrDiklLqr_66MHz6gpNQiJHn2sxJfEQDtNK7If-MhevqHsGXKXVadySpi20NzapEOQenM6iGd5E82Z7sDz53NyNAXwIPUxQg9cAT65VAsjcmH5QLW__w3_UzIzI8_oT-8YwhPg8vz85sdM1EW4DpCEeZO1raVZDPpaY06JsL1KC--Wzf0R7Tf7MKJJp_PosYArKksVQlFdxhlj2xq1nDP2L3Wx0b5yOhxab5XV71WV2zQTbUByM8tHejlJvXpx0Ru';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Validasi Jurnal — SIAMANG</title>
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
        <span class="hidden sm:block border-l border-line pl-4 ml-2 text-sm font-semibold text-muted">Validasi Jurnal</span>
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
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Validasi Jurnal · Mahasiswa Bimbingan</div>
        <h1 class="font-headline text-3xl font-bold"><?= esc($satuMahasiswa ?? 'Jurnal Mahasiswa') ?></h1>
        <p><?= $jumlah['all'] ?> jurnal · <?= $jumlah['pending'] > 0 ? $jumlah['pending'] . ' menunggu persetujuan' : 'semua sudah ditinjau' ?></p>
      </div>
      <a href="<?= base_url('dashboard') ?>" class="relative inline-flex items-center gap-2 rounded-full bg-white text-primary px-6 py-2 text-sm font-semibold">
        <span class="material-symbols-outlined text-base">arrow_back</span>Kembali ke Dashboard
      </a>
    </section>

    <?php foreach (['success' => 'bg-green-100 text-green-900', 'error' => 'bg-red-100 text-red-900'] as $key => $kelas): ?>
      <?php if (session()->getFlashdata($key)): ?>
        <div role="alert" class="rounded-xl p-4 text-sm <?= $kelas ?>"><?= esc(session()->getFlashdata($key)) ?></div>
      <?php endif ?>
    <?php endforeach ?>

    <div class="self-start flex flex-wrap gap-1 rounded-full bg-white border border-line p-1 text-sm font-semibold">
      <?php foreach ($labelTab as $key => $label): ?>
        <button type="button" data-filter="<?= $key ?>" aria-pressed="<?= $awal === $key ? 'true' : 'false' ?>"
          class="rounded-full px-4 py-1 aria-pressed:bg-primary aria-pressed:text-white"><?= $label ?> <?= $jumlah[$key] ?></button>
      <?php endforeach ?>
    </div>

    <?php foreach ($journals as $j): ?>
      <?php
      $ts      = strtotime($j['tanggal']);
      $status  = $j['status'];
      $tanggal = $ts ? $namaHari[(int) date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts) : $j['tanggal'];
      $foto    = ! empty($j['bukti']) ? base_url('journal/bukti/' . (int) $j['id']) : null;
      ?>
      <article data-status="<?= esc($status, 'attr') ?>" <?= $awal === 'pending' && $status !== 'pending' ? 'hidden' : '' ?>
        class="rounded-2xl bg-white border <?= $status === 'pending' ? 'border-[#9A3412]' : 'border-line' ?> shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-[120px_1fr_340px]">

        <div class="bg-soft p-6 flex lg:flex-col items-center justify-center gap-1 text-center text-xs text-muted">
          <?php if ($ts): ?>
            <span class="font-semibold uppercase tracking-wider"><?= $namaHari[(int) date('w', $ts)] ?></span>
            <span class="font-headline text-4xl font-bold text-primary"><?= date('j', $ts) ?></span>
            <span><?= $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts) ?></span>
          <?php else: ?>
            <span><?= esc($j['tanggal']) ?></span>
          <?php endif ?>
        </div>

        <div class="p-6 flex flex-col gap-4 min-w-0">
          <div>
            <?php if (! $satuMahasiswa): ?>
              <div class="text-sm font-semibold text-primary"><?= esc($j['nama_mahasiswa']) ?></div>
            <?php endif ?>
            <div class="text-xs font-semibold uppercase tracking-wider text-muted">Kegiatan Harian</div>
            <h2 class="font-headline font-bold break-words whitespace-pre-line"><?= esc($j['deskripsi']) ?></h2>
          </div>
          <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-muted mb-2">Foto Bukti</div>
            <?php if ($foto): ?>
              <button type="button" data-foto="<?= esc($foto, 'attr') ?>" data-caption="<?= esc($j['nama_mahasiswa'] . ' · ' . $tanggal, 'attr') ?>"
                class="relative block w-56 rounded-xl overflow-hidden border border-line" aria-label="Perbesar foto bukti">
                <img src="<?= esc($foto, 'attr') ?>" alt="Foto bukti kegiatan" loading="lazy" class="w-full h-36 object-cover">
                <span class="absolute bottom-2 right-2 rounded-full bg-primary text-white px-3 py-1 text-xs font-semibold">Perbesar</span>
              </button>
            <?php else: ?>
              <span class="text-sm text-muted">Tidak ada foto bukti</span>
            <?php endif ?>
          </div>
        </div>

        <div class="bg-soft p-6 flex flex-col gap-4">
          <span class="self-start rounded-full px-4 py-1 text-xs font-semibold <?= $warna[$status] ?? $warna['pending'] ?>"><?= $labelTab[$status] ?? esc(ucfirst($status)) ?></span>
          <?php if ($status === 'pending'): ?>
            <form method="post" action="<?= base_url('mentor/journal/approve/' . (int) $j['id']) ?>" class="flex flex-col gap-2">
              <?= csrf_field() ?>
              <label for="note-<?= (int) $j['id'] ?>" class="text-xs font-semibold uppercase tracking-wider text-muted">Catatan Mentor</label>
              <textarea id="note-<?= (int) $j['id'] ?>" name="mentor_note" rows="3" placeholder="Opsional saat menyetujui, wajib saat menolak..."
                class="w-full rounded-xl border border-line bg-white px-4 py-2 text-sm"></textarea>
              <p data-hint hidden class="text-xs text-red-700">Tuliskan alasan penolakan agar mahasiswa tahu apa yang perlu diperbaiki.</p>
              <div class="grid grid-cols-2 gap-2">
                <button type="submit" class="inline-flex items-center justify-center gap-1 rounded-full bg-green-800 text-white py-2 text-sm font-semibold">
                  <span class="material-symbols-outlined text-base">check</span>Setujui
                </button>
                <button type="submit" data-reject formaction="<?= base_url('mentor/journal/reject/' . (int) $j['id']) ?>"
                  class="inline-flex items-center justify-center gap-1 rounded-full bg-white border border-line text-red-700 py-2 text-sm font-semibold">
                  <span class="material-symbols-outlined text-base">close</span>Tolak
                </button>
              </div>
            </form>
          <?php else: ?>
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider text-muted">Catatan Mentor</div>
              <p class="rounded-xl bg-white border border-line px-4 py-2 text-sm break-words"><?= esc(! empty($j['mentor_note']) ? $j['mentor_note'] : 'Tanpa catatan') ?></p>
            </div>
          <?php endif ?>
        </div>
      </article>
    <?php endforeach ?>

    <div id="empty-state" <?= empty($journals) ? '' : 'hidden' ?> class="rounded-2xl bg-white border border-line p-8 text-center text-sm">
      <b id="empty-title" class="block font-headline text-base">Belum ada jurnal</b>
      <span id="empty-desc">Mahasiswa ini belum mengisi jurnal kegiatan.</span>
    </div>
  </main>

  <dialog id="lightbox" aria-label="Foto bukti" class="rounded-2xl p-6 max-w-2xl w-full">
    <div class="flex items-center justify-between gap-4 mb-4">
      <b id="lb-caption" class="font-headline"></b>
      <button type="button" id="lb-close" aria-label="Tutup" class="material-symbols-outlined w-9 h-9 rounded-full bg-soft">close</button>
    </div>
    <img id="lb-img" alt="Foto bukti kegiatan" class="w-full max-h-[70vh] object-contain">
  </dialog>

  <footer class="border-t border-[#0B4F9E] bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap justify-between gap-2 text-xs text-[#ABC7FF]">
      <span>© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
      <span>Portal Pembimbing Lapangan</span>
    </div>
  </footer>

  <script>
    (function() {
      const tabs = document.querySelectorAll('[data-filter]');
      const cards = document.querySelectorAll('article[data-status]');
      const messages = {
        pending: ['Tidak ada yang menunggu', 'Semua jurnal mahasiswa ini sudah kamu tinjau.'],
        approved: ['Belum ada yang disetujui', 'Jurnal yang kamu setujui akan tampil di sini.'],
        rejected: ['Tidak ada yang ditolak', 'Jurnal yang ditolak beserta alasannya akan tampil di sini.']
      };

      tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
          const filter = tab.dataset.filter;
          let n = 0;
          cards.forEach(function(card) {
            card.hidden = filter !== 'all' && card.dataset.status !== filter;
            if (!card.hidden) n++;
          });
          tabs.forEach(function(t) {
            t.setAttribute('aria-pressed', t === tab);
          });
          const msg = messages[filter] || ['Belum ada jurnal', 'Mahasiswa ini belum mengisi jurnal kegiatan.'];
          document.getElementById('empty-title').textContent = msg[0];
          document.getElementById('empty-desc').textContent = msg[1];
          document.getElementById('empty-state').hidden = n > 0;
        });
      });

      // Menolak wajib disertai alasan
      document.querySelectorAll('[data-reject]').forEach(function(btn) {
        const form = btn.closest('form');
        const note = form.querySelector('textarea');
        const hint = form.querySelector('[data-hint]');
        btn.addEventListener('click', function(e) {
          if (note.value.trim()) return;
          e.preventDefault();
          hint.hidden = false;
          note.focus();
        });
        note.addEventListener('input', function() {
          hint.hidden = true;
        });
      });

      const box = document.getElementById('lightbox');
      document.querySelectorAll('[data-foto]').forEach(function(btn) {
        btn.addEventListener('click', function() {
          document.getElementById('lb-img').src = btn.dataset.foto;
          document.getElementById('lb-caption').textContent = btn.dataset.caption;
          box.showModal();
        });
      });
      document.getElementById('lb-close').addEventListener('click', function() {
        box.close();
      });
      box.addEventListener('click', function(e) {
        if (e.target === box) box.close();
      });
    })();
  </script>
</body>

</html>