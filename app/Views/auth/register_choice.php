<?php
// Gambar batik dari Google Stitch. Cukup ganti di sini kalau gambarnya sudah disimpan sendiri.
$batik = 'https://lh3.googleusercontent.com/aida/ALJJyrA6apcnUo8JyP2pbMREo1Fc68dVjZ4UKNsHS9d9ljOU1F0A23f6DEIIy7Sxas3m0pd-uQo4i4nF7xHfsHCSSXqquiVVEeMacHTwkFcGKkvP4Nx8K-nMD2AB2Z8fiqDXTdAhBj_o_XWt1CHNqRskDy2UqE7xcUQ0LDcf-78rgiGf4sBYekr9AYmgfNLVtfRVS_B02hw8JN20UXXdEmpd4QG5NXM1jvpxojE5aHwZ5_xUrtdfzp2VqKF_rBfTOIWcqNf4';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Registrasi — Sistem Jurnal Magang</title>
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
            'headline-md': ['20px', {
              lineHeight: '28px',
              letterSpacing: '-0.2px',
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
          Mulai Perjalanan Magangmu
        </h1>
        <p class="font-body text-body-lg text-light-inverse-primary max-w-2xl text-pretty">
          Daftarkan dirimu ke sistem jurnal digital Diskominfo dan mulai catat kegiatan magang secara mudah dan terstruktur.
        </p>
      </div>

      <section class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant p-6 sm:p-10 shadow-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col items-center gap-gutter-xs text-center">
          <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm uppercase tracking-wider">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">person_add</span>
            <span>Buat Akun Baru</span>
          </span>
          <h2 class="font-headline text-headline-lg text-light-on-surface">Pilih Jenis Registrasi</h2>
          <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">Daftar sesuai peranmu di sistem jurnal magang Diskominfo.</p>
        </div>

        <div class="flex flex-col gap-gutter-md" role="group" aria-label="Pilihan jenis registrasi">
          <a href="<?= base_url('register/mahasiswa') ?>" class="group w-full text-left rounded-xl border border-light-outline-variant bg-light-surface-container-low hover:bg-light-surface-container-lowest hover:border-light-primary p-gutter-md transition-colors duration-state-change flex items-center justify-between gap-gutter-md focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
            <div class="flex items-start gap-gutter-md">
              <div class="w-12 h-12 rounded-lg bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">school</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <span class="inline-flex self-start items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm uppercase tracking-wider">Mahasiswa</span>
                <span class="font-headline text-title-md text-light-on-surface">Registrasi Mahasiswa</span>
                <span class="font-body text-body-md text-light-on-surface-variant text-pretty">Untuk peserta magang yang akan mengisi jurnal kegiatan harian.</span>
              </div>
            </div>
            <span class="material-symbols-outlined text-headline-md text-light-on-surface-variant group-hover:text-light-primary shrink-0 transition-colors duration-state-change" aria-hidden="true">chevron_right</span>
          </a>

          <a href="<?= base_url('register/mentor') ?>" class="group w-full text-left rounded-xl border border-light-outline-variant bg-light-surface-container-low hover:bg-light-surface-container-lowest hover:border-light-primary p-gutter-md transition-colors duration-state-change flex items-center justify-between gap-gutter-md focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
            <div class="flex items-start gap-gutter-md">
              <div class="w-12 h-12 rounded-lg bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">work</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <span class="inline-flex self-start items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm uppercase tracking-wider">Mentor</span>
                <span class="font-headline text-title-md text-light-on-surface">Registrasi Mentor</span>
                <span class="font-body text-body-md text-light-on-surface-variant text-pretty">Untuk pembimbing magang yang memantau dan memvalidasi jurnal peserta.</span>
              </div>
            </div>
            <span class="material-symbols-outlined text-headline-md text-light-on-surface-variant group-hover:text-light-primary shrink-0 transition-colors duration-state-change" aria-hidden="true">chevron_right</span>
          </a>
        </div>

        <div class="flex items-center gap-gutter-md">
          <div class="h-px flex-1 bg-light-outline-variant"></div>
          <span class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">atau</span>
          <div class="h-px flex-1 bg-light-outline-variant"></div>
        </div>

        <div class="flex flex-col items-center gap-gutter-sm text-center">
          <a href="<?= base_url('login') ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_back</span>
            <span>Kembali ke halaman login</span>
          </a>
          <div class="flex items-center justify-center gap-gutter-xs">
            <span class="font-body text-body-md text-light-on-surface-variant">Sudah punya akun?</span>
            <a href="<?= base_url('login') ?>" class="font-label text-label-lg text-light-primary hover:text-light-primary-container transition-colors duration-state-change">Masuk di sini</a>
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

</body>

</html>