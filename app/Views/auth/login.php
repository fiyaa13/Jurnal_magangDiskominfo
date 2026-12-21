<?php
// Gambar batik dari Google Stitch. Cukup ganti di sini kalau gambarnya sudah disimpan sendiri.
$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrAanU5aBTYDIq_HicEFBLfNiBPAojoHVXkgUrEe6GhFggEXFP03nPF4geZfBoKAp5xpaSO-q2RIWJX_-qgQlHObaZ7F9V4gdGANymYC4xMBXG8SVHPZFhvIR4ppdh3EGBmo8XnvKrR7zvd-GyMGkNYlWgOi5xcB-fMSvsFGf3fatv-Fu0J8-x1thQrmz3zEQuW-8bJl-pHfyPeu_feGgblmS90JMpHJOG_oBUmHRDuwyjMwnUuG-a07IbEvSTS9YcXX';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Sistem Jurnal Magang</title>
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
          Catat Kegiatan Magang dengan Mudah
        </h1>
        <p class="font-body text-body-lg text-light-inverse-primary max-w-2xl text-pretty">
          Tulis, pantau, dan validasi aktivitas magang harianmu dalam satu portal terpadu.
        </p>
      </div>

      <section class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant p-6 sm:p-10 shadow-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs text-center">
          <h2 class="font-headline text-headline-lg text-light-on-surface">Masuk ke Akun</h2>
          <p class="font-body text-body-lg text-light-on-surface-variant">Gunakan email terdaftar atau NIM mahasiswa.</p>
        </div>

        <!-- Pesan dari backend -->
        <?php if (session()->getFlashdata('error')): ?>
          <div role="alert" class="rounded-lg px-gutter-md py-gutter-sm bg-light-error-container text-light-on-error-container font-body text-label-sm flex items-center gap-gutter-xs">
            <span class="material-symbols-outlined text-body-md shrink-0" aria-hidden="true">info</span>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
          </div>
        <?php endif ?>

        <?php if (session()->getFlashdata('success')): ?>
          <div role="status" class="rounded-lg px-gutter-md py-gutter-sm bg-success-container text-on-success-container font-body text-label-sm flex items-center gap-gutter-xs">
            <span class="material-symbols-outlined text-body-md shrink-0" aria-hidden="true">check_circle</span>
            <span><?= esc(session()->getFlashdata('success')) ?></span>
          </div>
        <?php endif ?>

        <form id="login-form" action="<?= base_url('login') ?>" method="post" class="flex flex-col gap-gutter-md" novalidate>
          <?= csrf_field() ?>

          <div class="flex flex-col gap-gutter-xs">
            <label for="identity" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Email atau NIM</label>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">person</span>
              <input id="identity" name="identity" type="text" value="<?= esc(old('identity'), 'attr') ?>" autocomplete="username" placeholder="email@kampus.ac.id atau NIM" autofocus required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low pl-11 pr-4 py-3.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container transition-colors duration-state-change">
            </div>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <label for="pw-input" class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">Password</label>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-body-lg text-light-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">lock</span>
              <input id="pw-input" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low pl-11 pr-12 py-3.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary-container transition-colors duration-state-change">
              <button type="button" id="pw-toggle-btn" aria-label="Tampilkan password" class="absolute right-3 p-1 rounded-full text-light-on-surface-variant hover:bg-light-surface-container transition-colors duration-state-change flex items-center justify-center">
                <span id="pw-icon" class="material-symbols-outlined text-body-lg" aria-hidden="true">visibility</span>
              </button>
            </div>
          </div>

          <div id="form-feedback" role="alert" hidden class="rounded-lg px-gutter-md py-gutter-sm bg-light-error-container text-light-on-error-container font-body text-label-sm flex items-center gap-gutter-xs">
            <span class="material-symbols-outlined text-body-md shrink-0" aria-hidden="true">info</span>
            <span>Isi email/NIM dan kata sandi untuk melanjutkan.</span>
          </div>

          <button type="submit" class="w-full rounded-full bg-light-primary hover:bg-light-primary-container text-light-on-primary font-label text-label-lg py-3.5 px-gutter-lg transition-colors duration-state-change flex items-center justify-center gap-gutter-sm">
            <span>Login</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
          </button>
        </form>

        <div class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-center gap-gutter-xs">
          <span class="font-body text-body-md text-light-on-surface-variant">Belum punya akun?</span>
          <a href="<?= base_url('register') ?>" class="font-label text-label-lg text-light-primary hover:text-light-primary-container transition-colors duration-state-change">Daftar sekarang</a>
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
      const form = document.getElementById('login-form');
      const idInput = document.getElementById('identity');
      const pwInput = document.getElementById('pw-input');
      const pwToggle = document.getElementById('pw-toggle-btn');
      const pwIcon = document.getElementById('pw-icon');
      const feedback = document.getElementById('form-feedback');

      pwToggle.addEventListener('click', function() {
        const show = pwInput.type === 'password';
        pwInput.type = show ? 'text' : 'password';
        pwIcon.textContent = show ? 'visibility_off' : 'visibility';
        pwToggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
      });

      // Hanya tahan pengiriman kalau ada kolom kosong; selain itu diproses backend
      form.addEventListener('submit', function(e) {
        const empty = !idInput.value.trim() || !pwInput.value;
        feedback.hidden = !empty;
        if (empty) e.preventDefault();
      });
    })();
  </script>
</body>

</html>