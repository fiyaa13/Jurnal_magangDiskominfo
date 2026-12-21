<?php
$errors = session()->getFlashdata('errors') ?? [];
// Gambar batik dari Google Stitch. Cukup ganti di sini kalau gambarnya sudah disimpan sendiri.
$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrA6apcnUo8JyP2pbMREo1Fc68dVjZ4UKNsHS9d9ljOU1F0A23f6DEIIy7Sxas3m0pd-uQo4i4nF7xHfsHCSSXqquiVVEeMacHTwkFcGKkvP4Nx8K-nMD2AB2Z8fiqDXTdAhBj_o_XWt1CHNqRskDy2UqE7xcUQ0LDcf-78rgiGf4sBYekr9AYmgfNLVtfRVS_B02hw8JN20UXXdEmpd4QG5NXM1jvpxojE5aHwZ5_xUrtdfzp2VqKF_rBfTOIWcqNf4';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Mahasiswa — Sistem Jurnal Magang</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'success-container': '#D9F9DA',
            'on-success-container': '#00210B',
            'light-primary': '#003877',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#0B4F9E',
            'light-secondary-container': '#C6D7FD',
            'light-on-secondary-container': '#1F304E',
            'light-surface-container-high': '#E5E8EC',
            'light-error': '#BA1A1A',
            warning: '#9A3412',
            success: '#166534',
            'light-error-container': '#FFDAD6',
            'light-on-error-container': '#93000A',
            'light-surface': '#F7FAFE',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F1F4F8',
            'light-surface-container': '#EBEEF2',
            'light-on-surface': '#181C1F',
            'light-on-surface-variant': '#424751',
            'light-outline-variant': '#C2C6D3',
            'light-inverse-primary': '#ABC7FF',
          },
          borderRadius: {
            sm: '8px',
            DEFAULT: '12px',
            md: '12px',
            lg: '16px',
            xl: '20px',
            full: '9999px'
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'page-margin': '32px',
          },
          fontFamily: {
            headline: ['"Mona Sans"', 'sans-serif'],
            body: ['"Commissioner"', 'sans-serif'],
            label: ['"Commissioner"', 'sans-serif'],
          },
          fontSize: {
            'display-lg': ['40px', {
              lineHeight: '44px',
              letterSpacing: '-0.75px',
              fontWeight: '700'
            }],
            'display-lg-mobile': ['30px', {
              lineHeight: '36px',
              letterSpacing: '-0.5px',
              fontWeight: '700'
            }],
            'headline-lg': ['28px', {
              lineHeight: '34px',
              letterSpacing: '-0.4px',
              fontWeight: '700'
            }],
            'title-md': ['16px', {
              lineHeight: '24px',
              fontWeight: '600'
            }],
            'body-lg': ['15px', {
              lineHeight: '22px',
              fontWeight: '400'
            }],
            'body-md': ['14px', {
              lineHeight: '20px',
              fontWeight: '400'
            }],
            'label-lg': ['14px', {
              lineHeight: '20px',
              letterSpacing: '0.1px',
              fontWeight: '600'
            }],
            'label-sm': ['12px', {
              lineHeight: '16px',
              letterSpacing: '0.3px',
              fontWeight: '600'
            }],
          },
          transitionDuration: {
            'state-change': '120ms'
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      overflow: hidden;
      white-space: nowrap;
      vertical-align: middle;
    }

    [hidden] {
      display: none !important;
    }
  </style>
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col justify-between relative overflow-hidden bg-light-primary text-light-on-primary">

    <!-- Panel batik kiri & kanan (disembunyikan di layar HP) -->
    <div class="hidden md:block absolute inset-y-0 left-0 w-[24%] min-w-[220px] max-w-[460px] overflow-hidden pointer-events-none" aria-hidden="true">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="w-full h-full object-cover object-left">
      <div class="absolute inset-0 bg-gradient-to-r from-light-primary/15 via-light-primary/40 to-light-primary"></div>
    </div>
    <div class="hidden md:block absolute inset-y-0 right-0 w-[24%] min-w-[220px] max-w-[460px] overflow-hidden pointer-events-none" aria-hidden="true">
      <img src="<?= esc($batik, 'attr') ?>" alt="" class="w-full h-full object-cover object-left -scale-x-100">
      <div class="absolute inset-0 bg-gradient-to-l from-light-primary/15 via-light-primary/40 to-light-primary"></div>
    </div>

    <main class="relative z-10 max-w-7xl w-full mx-auto px-gutter-md sm:px-page-margin py-gutter-xl flex-1 flex flex-col items-center justify-center gap-gutter-xl">
      <div class="max-w-3xl mx-auto text-center flex flex-col items-center gap-gutter-sm">
        <div class="inline-flex items-center gap-gutter-sm pl-2 pr-5 py-1.5 rounded-full bg-light-surface-container-lowest text-light-on-surface shadow-md mb-gutter-xs">
          <div class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
          </div>
          <div class="flex flex-col text-left">
            <span class="font-headline text-label-lg text-light-on-surface leading-tight">Sistem Jurnal Magang</span>
            <span class="font-body text-label-sm text-light-on-surface-variant leading-tight">Diskominfo Wonogiri</span>
          </div>
        </div>
        <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-primary text-balance">
          Daftar &amp; Mulai Jurnal
        </h1>
        <p class="font-body text-body-lg text-light-inverse-primary max-w-2xl text-pretty">
          Lengkapi data dirimu untuk bergabung ke sistem jurnal digital Diskominfo Wonogiri.
        </p>
      </div>

      <section class="w-full max-w-2xl rounded-xl bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant p-6 sm:p-8 shadow-xl flex flex-col gap-gutter-md">
        <div class="flex flex-col items-center gap-gutter-xs text-center">
          <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm uppercase tracking-wider">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">school</span>
            <span>Mahasiswa Magang</span>
          </span>
          <h2 class="font-headline text-headline-lg text-light-on-surface">Registrasi Mahasiswa Magang</h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Lengkapi semua data di bawah ini untuk membuat akun.</p>
        </div>

        <?php if ($errors || session()->getFlashdata('error')): ?>
          <div role="alert" class="rounded-lg px-gutter-md py-gutter-sm bg-light-error-container text-light-on-error-container font-body text-label-sm flex items-center gap-gutter-xs">
            <span class="material-symbols-outlined text-body-md shrink-0" aria-hidden="true">info</span>
            <span><?= esc(session()->getFlashdata('error') ?? 'Periksa kembali isian yang ditandai merah di bawah.') ?></span>
          </div>
        <?php endif ?>

        <form id="reg-form" action="<?= base_url('register/mahasiswa') ?>" method="post" class="flex flex-col gap-gutter-md" novalidate>
          <?= csrf_field() ?>

          <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-xs pb-gutter-xs border-b border-light-outline-variant">
              <span class="material-symbols-outlined text-body-lg text-light-primary" aria-hidden="true">person</span>
              <span class="font-label text-label-sm uppercase tracking-wider text-light-primary">Data Akun</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="name" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Nama Lengkap</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">person</span>
                  <input id="name" name="name" type="text" value="<?= esc(old('name'), 'attr') ?>" autocomplete="name" placeholder="Nama lengkap sesuai KTP" required class="w-full rounded-lg border <?= isset($errors['name']) ? 'border-light-error' : 'border-light-outline-variant' ?> bg-light-surface-container-low pl-11 pr-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container">
                </div>
                <?php if (isset($errors['name'])): ?>
                  <p class="font-body text-label-sm text-light-error"><?= esc($errors['name']) ?></p>
                <?php endif ?>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="email" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Email</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">mail</span>
                  <input id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" autocomplete="email" placeholder="nama@kampus.ac.id" required class="w-full rounded-lg border <?= isset($errors['email']) ? 'border-light-error' : 'border-light-outline-variant' ?> bg-light-surface-container-low pl-11 pr-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container">
                </div>
                <?php if (isset($errors['email'])): ?>
                  <p class="font-body text-label-sm text-light-error"><?= esc($errors['email']) ?></p>
                <?php endif ?>
              </div>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="pw-input" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Password</label>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">lock</span>
                <input id="pw-input" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required class="w-full rounded-lg border <?= isset($errors['password']) ? 'border-light-error' : 'border-light-outline-variant' ?> bg-light-surface-container-low pl-11 pr-12 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container">
                <button type="button" id="pw-toggle-btn" aria-label="Tampilkan password" class="absolute right-3 p-1 rounded-full text-light-on-surface-variant hover:bg-light-surface-container flex items-center justify-center">
                  <span id="pw-icon" class="material-symbols-outlined text-body-lg" aria-hidden="true">visibility</span>
                </button>
              </div>
              <?php if (isset($errors['password'])): ?>
                <p class="font-body text-label-sm text-light-error"><?= esc($errors['password']) ?></p>
              <?php endif ?>
            </div>
            <div class="flex items-center justify-between gap-gutter-md">
              <div class="grid grid-cols-4 gap-1.5 flex-1" aria-hidden="true">
                <span data-strength-bar class="h-1.5 rounded-full bg-light-surface-container-high"></span>
                <span data-strength-bar class="h-1.5 rounded-full bg-light-surface-container-high"></span>
                <span data-strength-bar class="h-1.5 rounded-full bg-light-surface-container-high"></span>
                <span data-strength-bar class="h-1.5 rounded-full bg-light-surface-container-high"></span>
              </div>
              <span id="pw-lbl" class="font-label text-label-sm text-light-on-surface-variant">Min. 8 karakter</span>
            </div>
          </div>

          <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-xs pb-gutter-xs border-b border-light-outline-variant">
              <span class="material-symbols-outlined text-body-lg text-warning" aria-hidden="true">school</span>
              <span class="font-label text-label-sm uppercase tracking-wider text-warning">Data Magang</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="nim" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">NIM</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">badge</span>
                  <input id="nim" name="nim" type="text" value="<?= esc(old('nim'), 'attr') ?>" placeholder="Nomor Induk Mahasiswa" required class="w-full rounded-lg border <?= isset($errors['nim']) ? 'border-light-error' : 'border-light-outline-variant' ?> bg-light-surface-container-low pl-11 pr-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container">
                </div>
                <?php if (isset($errors['nim'])): ?>
                  <p class="font-body text-label-sm text-light-error"><?= esc($errors['nim']) ?></p>
                <?php endif ?>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="asal_universitas" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Asal Universitas</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">account_balance</span>
                  <input id="asal_universitas" name="asal_universitas" type="text" value="<?= esc(old('asal_universitas'), 'attr') ?>" placeholder="Nama universitas" required class="w-full rounded-lg border <?= isset($errors['asal_universitas']) ? 'border-light-error' : 'border-light-outline-variant' ?> bg-light-surface-container-low pl-11 pr-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container">
                </div>
                <?php if (isset($errors['asal_universitas'])): ?>
                  <p class="font-body text-label-sm text-light-error"><?= esc($errors['asal_universitas']) ?></p>
                <?php endif ?>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bidang_magang" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Bidang Magang</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">domain</span>
                  <input id="bidang_magang" name="bidang_magang" type="text" value="<?= esc(old('bidang_magang'), 'attr') ?>" placeholder="Contoh: Bidang TI" required class="w-full rounded-lg border <?= isset($errors['bidang_magang']) ? 'border-light-error' : 'border-light-outline-variant' ?> bg-light-surface-container-low pl-11 pr-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container">
                </div>
                <?php if (isset($errors['bidang_magang'])): ?>
                  <p class="font-body text-label-sm text-light-error"><?= esc($errors['bidang_magang']) ?></p>
                <?php endif ?>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="periode_magang" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Periode Magang</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">calendar_month</span>
                  <input id="periode_magang" name="periode_magang" type="text" value="<?= esc(old('periode_magang'), 'attr') ?>" placeholder="Contoh: Jan–Jun 2026" required class="w-full rounded-lg border <?= isset($errors['periode_magang']) ? 'border-light-error' : 'border-light-outline-variant' ?> bg-light-surface-container-low pl-11 pr-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container">
                </div>
                <?php if (isset($errors['periode_magang'])): ?>
                  <p class="font-body text-label-sm text-light-error"><?= esc($errors['periode_magang']) ?></p>
                <?php endif ?>
              </div>
            </div>
          </div>

          <div id="form-feedback" role="alert" hidden class="rounded-lg px-gutter-md py-gutter-sm bg-light-error-container text-light-on-error-container font-body text-label-sm flex items-center gap-gutter-xs">
            <span class="material-symbols-outlined text-body-md shrink-0" aria-hidden="true">info</span>
            <span id="form-feedback-text"></span>
          </div>

          <button type="submit" class="w-full rounded-full bg-light-primary hover:bg-light-primary-container text-light-on-primary font-label text-label-lg py-3.5 px-gutter-lg flex items-center justify-center gap-gutter-sm">
            <span>Daftar sebagai Mahasiswa</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">person_add</span>
          </button>
        </form>

        <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
          <a href="<?= base_url('register') ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Pilih jenis registrasi</span>
          </a>
          <div class="flex items-center gap-gutter-xs">
            <span class="font-body text-body-md text-light-on-surface-variant">Sudah punya akun?</span>
            <a href="<?= base_url('login') ?>" class="font-label text-label-lg text-light-primary hover:text-light-primary-container">Masuk di sini</a>
          </div>
        </div>
      </section>
    </main>

    <footer class="relative z-10 w-full border-t border-light-primary-container bg-light-primary/70">
      <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm">
        <span class="font-body text-label-sm text-light-inverse-primary">© 2026 Dinas Komunikasi dan Informatika Wonogiri</span>
        <span class="font-body text-label-sm text-light-inverse-primary">Portal Jurnal Digital</span>
      </div>
    </footer>

  </div>

  <script>
    (function() {
      const form = document.getElementById('reg-form');
      const pwInput = document.getElementById('pw-input');
      const pwToggle = document.getElementById('pw-toggle-btn');
      const pwIcon = document.getElementById('pw-icon');
      const bars = document.querySelectorAll('[data-strength-bar]');
      const pwLabel = document.getElementById('pw-lbl');
      const feedback = document.getElementById('form-feedback');
      const feedbackText = document.getElementById('form-feedback-text');

      pwToggle.addEventListener('click', function() {
        const show = pwInput.type === 'password';
        pwInput.type = show ? 'text' : 'password';
        pwIcon.textContent = show ? 'visibility_off' : 'visibility';
        pwToggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
      });

      pwInput.addEventListener('input', function() {
        const val = pwInput.value;
        const score = [val.length >= 8, /[A-Z]/.test(val), /[0-9]/.test(val), /[^A-Za-z0-9]/.test(val)].filter(Boolean).length;
        const labels = ['Min. 8 karakter', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];
        const colors = ['bg-light-surface-container-high', 'bg-light-error', 'bg-warning', 'bg-light-primary', 'bg-success'];
        bars.forEach(function(bar, i) {
          bar.className = 'h-1.5 rounded-full ' + (i < score ? colors[score] : colors[0]);
        });
        pwLabel.textContent = val ? labels[Math.max(1, score)] : labels[0];
      });

      // Cek cepat di browser; data yang lolos dikirim ke backend
      form.addEventListener('submit', function(e) {
        const missing = Array.from(form.querySelectorAll('input[required]')).some(function(el) {
          return !el.value.trim();
        });
        let message = '';
        if (missing) message = 'Lengkapi seluruh data akun dan data magang terlebih dahulu.';
        else if (pwInput.value.length < 8) message = 'Password minimal harus terdiri dari 8 karakter.';

        feedbackText.textContent = message;
        feedback.hidden = !message;
        if (message) e.preventDefault();
      });
    })();
  </script>
</body>

</html>