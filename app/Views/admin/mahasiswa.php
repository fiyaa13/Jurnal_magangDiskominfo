<?php

/**
 * Admin — Daftar Mahasiswa (atur pembimbing, reset password, hapus)
 *
 * @var array $mahasiswa
 * @var array $daftarMentor
 * @var array $menu
 */
$tanpaPembimbing = count(array_filter($mahasiswa, static fn($m) => empty($m['mentor_id'])));
$batik = base_url('images/batik.jpg');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Mahasiswa — SIAMANG</title>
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

  <?= view('partials/admin_header', ['active' => 'mahasiswa', 'stats' => ['tanpa_pembimbing' => $menu['mahasiswa'], 'mentor_menunggu' => $menu['mentor']]]) ?>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 flex flex-col gap-6">

    <section class="relative overflow-hidden rounded-2xl bg-primary text-white p-8 flex flex-wrap items-center justify-between gap-4">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="absolute inset-y-0 right-0 w-2/3 h-full object-cover object-right opacity-45">
      <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/30"></div>
      <div class="relative">
        <div class="text-xs font-semibold uppercase tracking-wider text-blue-200">Admin · Portal Jurnal Magang</div>
        <h1 class="font-headline text-3xl font-bold">Mahasiswa Magang</h1>
        <p class="max-w-prose">Tentukan pembimbing tiap mahasiswa. Mentor hanya melihat dan memvalidasi jurnal mahasiswa bimbingannya.</p>
      </div>
      <span class="relative inline-flex items-center gap-2 rounded-full bg-tint text-ink px-4 py-2 text-sm font-semibold">
        <span class="material-symbols-outlined text-base">groups</span><span id="list-count"><?= count($mahasiswa) ?> mahasiswa</span>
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

    <?php if (empty($daftarMentor)): ?>
      <div class="flash flash-error">
        <span>Belum ada mentor aktif. Verifikasi akun mentor dulu di <a href="<?= base_url('admin/mentor') ?>" class="font-semibold underline">halaman Mentor</a> sebelum mengatur pembimbing.</span>
      </div>
    <?php endif ?>

    <section aria-label="Pencarian dan Filter" class="flex flex-wrap items-center justify-between gap-4">
      <input id="search" type="search" autocomplete="off" aria-label="Cari mahasiswa" placeholder="Cari nama, NIM, email, atau universitas..."
        class="flex-1 min-w-64 rounded-full bg-white border border-line px-5 py-2 text-sm">
      <div class="inline-flex gap-1 rounded-full bg-soft border border-line p-1 text-sm font-semibold">
        <button type="button" data-filter="all" aria-pressed="true" class="rounded-full px-4 py-1 aria-pressed:bg-primary aria-pressed:text-white">Semua <?= count($mahasiswa) ?></button>
        <button type="button" data-filter="tanpa" aria-pressed="false" class="rounded-full px-4 py-1 aria-pressed:bg-primary aria-pressed:text-white">Belum ada pembimbing <?= $tanpaPembimbing ?></button>
      </div>
    </section>

    <section class="rounded-2xl bg-white border border-line shadow-sm overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-soft border-b border-line text-xs uppercase tracking-wider text-muted">
          <tr>
            <?php foreach (['Mahasiswa', 'NIM', 'Asal & Bidang', 'Jurnal', 'Pembimbing', 'Aksi'] as $judul): ?>
              <th scope="col" class="px-4 py-4"><?= esc($judul) ?></th>
            <?php endforeach ?>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">
          <?php foreach ($mahasiswa as $m): ?>
            <?php
            $punyaProfil = $m['nim'] !== null;
            $tanpa       = empty($m['mentor_id']);
            $cari        = mb_strtolower(implode(' ', [$m['name'], $m['nim'], $m['email'], $m['asal_universitas'], $m['bidang_magang']]));
            ?>
            <tr data-row data-tag="<?= $tanpa ? 'tanpa' : 'ada' ?>" data-search="<?= esc($cari, 'attr') ?>" class="hover:bg-soft">
              <td class="px-4 py-4">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-10 shrink-0 rounded-full grid place-items-center font-semibold <?= $tanpa ? 'bg-amber-100 text-amber-900' : 'bg-tint' ?>"><?= esc(mb_strtoupper(mb_substr($m['name'], 0, 1))) ?></span>
                  <div>
                    <div class="font-headline text-base font-bold"><?= esc($m['name']) ?></div>
                    <div class="text-muted"><?= esc($m['email']) ?></div>
                    <?php if ($tanpa): ?>
                      <span class="inline-block rounded-full bg-amber-100 text-amber-900 px-2 py-0.5 text-xs font-semibold">Perlu pembimbing</span>
                    <?php endif ?>
                  </div>
                </div>
              </td>
              <td class="px-4 py-4 font-mono"><?= esc($m['nim'] ?? '—') ?></td>
              <td class="px-4 py-4">
                <div class="font-semibold"><?= esc($m['asal_universitas'] ?? '—') ?></div>
                <div class="text-xs text-muted"><?= esc($m['bidang_magang'] ?? '—') ?> · <?= esc($m['periode_magang'] ?? '—') ?></div>
              </td>
              <td class="px-4 py-4">
                <span class="rounded-full bg-tint px-3 py-1 font-mono"><?= (int) $m['total_jurnal'] ?></span>
                <?php if ((int) $m['total_pending'] > 0): ?>
                  <div class="mt-2 text-xs text-amber-900 whitespace-nowrap"><?= (int) $m['total_pending'] ?> menunggu</div>
                <?php endif ?>
              </td>
              <td class="px-4 py-4">
                <?php if (! $punyaProfil): ?>
                  <span class="rounded-full bg-soft px-3 py-1 text-xs">Profil belum ada</span>
                <?php else: ?>
                  <form method="post" action="<?= base_url('admin/mahasiswa/pembimbing/' . (int) $m['id']) ?>" class="flex items-center gap-2">
                    <?= csrf_field() ?>
                    <select name="mentor_id" aria-label="Pembimbing <?= esc($m['name'], 'attr') ?>"
                      class="rounded-full border border-line py-1 pl-3 pr-8 <?= $tanpa ? 'bg-amber-100 text-amber-900' : 'bg-soft' ?>">
                      <option value="">— Belum ada —</option>
                      <?php foreach ($daftarMentor as $mt): ?>
                        <option value="<?= (int) $mt['id'] ?>" <?= (int) $m['mentor_id'] === (int) $mt['id'] ? 'selected' : '' ?>>
                          <?= esc($mt['name']) ?><?= ! empty($mt['bidang']) ? ' (' . esc($mt['bidang']) . ')' : '' ?>
                        </option>
                      <?php endforeach ?>
                    </select>
                    <button type="submit" class="rounded-full bg-primary text-white px-4 py-1 font-semibold">Simpan</button>
                  </form>
                <?php endif ?>
              </td>
              <td class="px-4 py-4">
                <div class="flex gap-2">
                  <a href="<?= base_url('admin/akun/edit/' . (int) $m['id']) ?>" class="inline-flex items-center gap-1 rounded-full bg-tint px-3 py-1 font-semibold">
                    <span class="material-symbols-outlined text-base">edit</span>Edit
                  </a>
                  <form method="post" action="<?= base_url('admin/akun/reset-password/' . (int) $m['id']) ?>"
                    data-confirm="Reset password <?= esc($m['name'], 'attr') ?>? Password lama tidak bisa dipakai lagi.">
                    <?= csrf_field() ?>
                    <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-soft border border-line px-3 py-1 font-semibold">
                      <span class="material-symbols-outlined text-base">lock_reset</span>Reset
                    </button>
                  </form>
                  <form method="post" action="<?= base_url('admin/akun/hapus/' . (int) $m['id']) ?>"
                    data-confirm="Hapus akun <?= esc($m['name'], 'attr') ?> beserta <?= (int) $m['total_jurnal'] ?> jurnal dan foto buktinya? Tindakan ini tidak bisa dibatalkan.">
                    <?= csrf_field() ?>
                    <button type="submit" class="inline-flex items-center gap-1 rounded-full border border-line text-red-700 px-3 py-1 font-semibold">
                      <span class="material-symbols-outlined text-base">delete</span>Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach ?>

          <tr id="no-result" hidden>
            <td colspan="6" class="p-8 text-center">Tidak ada yang cocok. Coba kata kunci atau tab lain.</td>
          </tr>
          <?php if (empty($mahasiswa)): ?>
            <tr>
              <td colspan="6" class="p-8 text-center">Belum ada mahasiswa. Mahasiswa akan muncul di sini setelah mendaftar.</td>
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
      let filter = 'all';

      function apply() {
        const q = search.value.trim().toLowerCase();
        let n = 0;
        rows.forEach(function(row) {
          const show = (filter === 'all' || row.dataset.tag === filter) && row.dataset.search.includes(q);
          row.hidden = !show;
          if (show) n++;
        });
        document.getElementById('list-count').textContent = n + ' mahasiswa';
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