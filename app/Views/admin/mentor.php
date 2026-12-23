<?php

/**
 * Admin — Daftar Mentor (verifikasi, reset password, hapus/tolak)
 *
 * @var array $mentor
 * @var array $menu
 */
$menunggu = count(array_filter($mentor, static fn($m) => (int) $m['is_verified'] === 0));
$awal     = $menunggu ? 'menunggu' : 'all';
$tampil   = $menunggu ?: count($mentor);
$batik = base_url('images/batik.jpg');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Mentor — SIAMANG</title>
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

  <?= view('partials/admin_header', ['active' => 'mentor', 'stats' => ['tanpa_pembimbing' => $menu['mahasiswa'], 'mentor_menunggu' => $menu['mentor']]]) ?>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 flex flex-col gap-6">

    <section class="relative overflow-hidden rounded-2xl bg-primary text-white p-8 flex flex-wrap items-center justify-between gap-4">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
      <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
      <div class="relative">
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Admin · Portal Jurnal Magang</div>
        <h1 class="font-headline text-3xl font-bold">Mentor / Pembimbing Lapangan</h1>
        <p class="max-w-prose">Mentor yang baru mendaftar baru bisa login setelah kamu setujui.</p>
      </div>
      <span class="relative inline-flex items-center gap-2 rounded-full bg-tint text-ink px-4 py-2 text-sm font-semibold">
        <span class="material-symbols-outlined text-base">supervisor_account</span><span id="list-count"><?= $tampil ?> dari <?= count($mentor) ?> mentor</span>
      </span>
    </section>

    <?php foreach (['success' => 'flash-success', 'error' => 'flash-error'] as $key => $kelas): ?>
      <?php if (session()->getFlashdata($key)): ?>
        <div role="alert" class="flash <?= $kelas ?>"><?= esc(session()->getFlashdata($key)) ?></div>
      <?php endif ?>
    <?php endforeach ?>

    <?php if ($baru = session()->getFlashdata('password_baru')): ?>
      <div role="alert" class="rounded-xl bg-amber-100 text-amber-900 p-4 text-sm">
        Password baru untuk <b><?= esc($baru['nama']) ?></b> (<?= esc($baru['email']) ?>):
        <code class="select-all rounded bg-white px-2 py-1 text-base font-bold"><?= esc($baru['password']) ?></code>
        <p class="mt-1">Catat sekarang, karena hanya ditampilkan sekali. Saat login dengan password ini, pengguna akan diminta membuat password baru.</p>
      </div>
    <?php endif ?>

    <section aria-label="Pencarian dan Filter" class="flex flex-wrap items-center justify-between gap-4">
      <input id="search" type="search" autocomplete="off" aria-label="Cari mentor" placeholder="Cari nama, NIP, email, atau bidang..."
        class="flex-1 min-w-64 rounded-full bg-white border border-line px-5 py-2 text-sm">
      <div class="inline-flex gap-1 rounded-full bg-soft border border-line p-1 text-sm font-semibold">
        <button type="button" data-filter="all" aria-pressed="<?= $awal === 'all' ? 'true' : 'false' ?>" class="rounded-full px-4 py-1 aria-pressed:bg-primary aria-pressed:text-white">Semua <?= count($mentor) ?></button>
        <button type="button" data-filter="menunggu" aria-pressed="<?= $awal === 'menunggu' ? 'true' : 'false' ?>" class="rounded-full px-4 py-1 aria-pressed:bg-primary aria-pressed:text-white">Menunggu verifikasi <?= $menunggu ?></button>
      </div>
    </section>

    <section class="rounded-2xl bg-white border border-line shadow-sm overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-soft border-b border-line text-xs uppercase tracking-wider text-muted">
          <tr>
            <?php foreach (['Mentor', 'NIP', 'Jabatan & Bidang', 'Bimbingan', 'Status', 'Aksi'] as $judul): ?>
              <th scope="col" class="px-4 py-4"><?= esc($judul) ?></th>
            <?php endforeach ?>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">
          <?php foreach ($mentor as $m): ?>
            <?php
            $aktif  = (int) $m['is_verified'] === 1;
            $jumlah = (int) $m['jumlah_bimbingan'];
            $cari   = mb_strtolower(implode(' ', [$m['name'], $m['nip'], $m['email'], $m['jabatan'], $m['bidang']]));
            $pesan  = 'Hapus akun mentor ' . $m['name'] . '?' . ($jumlah > 0 ? " {$jumlah} mahasiswa bimbingannya akan menjadi tanpa pembimbing." : '');
            ?>
            <tr data-row data-tag="<?= $aktif ? 'aktif' : 'menunggu' ?>" data-search="<?= esc($cari, 'attr') ?>" class="hover:bg-soft"
              <?= $awal === 'menunggu' && $aktif ? 'hidden' : '' ?>>
              <td class="px-4 py-4">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-10 shrink-0 rounded-full grid place-items-center font-semibold <?= $aktif ? 'bg-tint' : 'bg-amber-100 text-amber-900' ?>"><?= esc(mb_strtoupper(mb_substr($m['name'], 0, 1))) ?></span>
                  <div>
                    <div class="font-headline text-base font-bold"><?= esc($m['name']) ?></div>
                    <div class="text-muted"><?= esc($m['email']) ?></div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-4 font-mono"><?= esc($m['nip'] ?? '—') ?></td>
              <td class="px-4 py-4">
                <div class="font-semibold"><?= esc($m['jabatan'] ?? '—') ?></div>
                <div class="text-xs text-muted"><?= esc($m['bidang'] ?? '—') ?></div>
              </td>
              <td class="px-4 py-4">
                <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold <?= $jumlah ? 'bg-tint' : 'bg-soft' ?>"><?= $jumlah ?> mahasiswa</span>
              </td>
              <td class="px-4 py-4">
                <?php if ($aktif): ?>
                  <span class="rounded-full bg-green-100 text-green-900 px-3 py-1 text-xs font-semibold">Aktif</span>
                <?php else: ?>
                  <span class="whitespace-nowrap rounded-full bg-amber-100 text-amber-900 px-3 py-1 text-xs font-semibold">Menunggu verifikasi</span>
                  <div class="mt-2 text-xs text-muted">Daftar <?= esc(date('d/m/Y', strtotime((string) $m['created_at']))) ?></div>
                <?php endif ?>
              </td>
              <td class="px-4 py-4">
                <div class="flex gap-2">
                  <a href="<?= base_url('admin/akun/edit/' . (int) $m['id']) ?>" class="inline-flex items-center gap-1 rounded-full bg-tint px-3 py-1 font-semibold">
                    <span class="material-symbols-outlined text-base">edit</span>Edit
                  </a>
                  <?php if (! $aktif): ?>
                    <form method="post" action="<?= base_url('admin/mentor/verifikasi/' . (int) $m['id']) ?>">
                      <?= csrf_field() ?>
                      <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-green-800 text-white px-3 py-1 font-semibold">
                        <span class="material-symbols-outlined text-base">check</span>Setujui
                      </button>
                    </form>
                    <form method="post" action="<?= base_url('admin/akun/hapus/' . (int) $m['id']) ?>"
                      data-confirm="Tolak dan hapus pendaftaran mentor <?= esc($m['name'], 'attr') ?>?">
                      <?= csrf_field() ?>
                      <button type="submit" class="inline-flex items-center gap-1 rounded-full border border-line text-red-700 px-3 py-1 font-semibold">
                        <span class="material-symbols-outlined text-base">close</span>Tolak
                      </button>
                    </form>
                  <?php else: ?>
                    <form method="post" action="<?= base_url('admin/akun/reset-password/' . (int) $m['id']) ?>"
                      data-confirm="Reset password <?= esc($m['name'], 'attr') ?>? Password lama tidak bisa dipakai lagi.">
                      <?= csrf_field() ?>
                      <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-soft border border-line px-3 py-1 font-semibold">
                        <span class="material-symbols-outlined text-base">lock_reset</span>Reset
                      </button>
                    </form>
                    <form method="post" action="<?= base_url('admin/akun/hapus/' . (int) $m['id']) ?>"
                      data-confirm="<?= esc($pesan, 'attr') ?>">
                      <?= csrf_field() ?>
                      <button type="submit" class="inline-flex items-center gap-1 rounded-full border border-line text-red-700 px-3 py-1 font-semibold">
                        <span class="material-symbols-outlined text-base">delete</span>Hapus
                      </button>
                    </form>
                  <?php endif ?>
                </div>
              </td>
            </tr>
          <?php endforeach ?>

          <tr id="no-result" hidden>
            <td colspan="6" class="p-8 text-center">Tidak ada yang cocok. Coba kata kunci atau tab lain.</td>
          </tr>
          <?php if (empty($mentor)): ?>
            <tr>
              <td colspan="6" class="p-8 text-center">Belum ada mentor. Mentor akan muncul di sini setelah mendaftar.</td>
            </tr>
          <?php endif ?>
        </tbody>
      </table>
    </section>
  </main>

  <footer class="border-t border-[#0B4F9E] bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex flex-wrap justify-between gap-2 text-xs text-[#ABC7FF]">
      <span>© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
      <span>Portal Administrator</span>
    </div>
  </footer>

  <script>
    (function() {
      const search = document.getElementById('search');
      const tabs = document.querySelectorAll('[data-filter]');
      const rows = document.querySelectorAll('[data-row]');
      let filter = document.querySelector('[data-filter][aria-pressed="true"]').dataset.filter;

      function apply() {
        const q = search.value.trim().toLowerCase();
        let n = 0;
        rows.forEach(function(row) {
          const show = (filter === 'all' || row.dataset.tag === filter) && row.dataset.search.includes(q);
          row.hidden = !show;
          if (show) n++;
        });
        document.getElementById('list-count').textContent = n + ' dari ' + rows.length + ' mentor';
        document.getElementById('no-result').hidden = n > 0 || rows.length === 0;
      }

      search.addEventListener('input', apply);
      tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
          filter = tab.dataset.filter;
          tabs.forEach(function(t) {
            t.setAttribute('aria-pressed', t === tab);
          });
          apply();
        });
      });

      document.querySelectorAll('form[data-confirm]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
          if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
      });
    })();
  </script>
  <script src="<?= base_url('js/ui-effects.js') ?>" defer></script>
</body>

</html>