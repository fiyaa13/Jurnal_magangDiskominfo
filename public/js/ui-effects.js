/**
 * SIAMANG — efek interaksi tombol
 *
 * 1. Hover : tombol terangkat, berbayang, dan BERUBAH WARNA
 *            (tombol gelap jadi lebih terang, tombol terang jadi kebiruan,
 *            tombol hapus/tolak jadi kemerahan).
 * 2. Klik  : tombol mengecil sesaat dan muncul gelombang (ripple) dari titik klik.
 * 3. Kirim : tombol submit menampilkan spinner "Memproses…" dan form tidak
 *            bisa terkirim dua kali.
 *
 * Cukup dipasang sekali per halaman:
 *   <script src="<?= base_url('js/ui-effects.js') ?>" defer></script>
 *
 * Pengguna yang mengaktifkan "kurangi animasi" di sistem operasinya
 * tetap mendapat umpan balik, tetapi tanpa gerakan.
 */
(function () {
  'use strict';

  // Elemen yang dianggap tombol
  var SELECTOR = [
    'button',
    'input[type="submit"]',
    'input[type="button"]',
    'a.btn', 'a[class*="btn-"]',
    'a[class*="rounded-full"]',
    'a[class*="rounded-xl"][class*="px-"]'
  ].join(',');

  // ---------- CSS ----------
  var css = '' +
    '.ux-btn{overflow:hidden;isolation:isolate;' +
    '' +
    'transition:transform .15s ease,box-shadow .15s ease,background-color .2s ease,color .2s ease,border-color .2s ease;' +
    '-webkit-tap-highlight-color:transparent}' +
    '.ux-rel{position:relative}' +
    '.ux-btn:not([disabled]):not([aria-busy="true"]):hover{transform:translateY(-2px);' +
    'box-shadow:0 6px 16px rgba(0,56,119,.18)}' +
    '.ux-btn.ux-hover{background-color:var(--ux-hover-bg)!important;border-color:var(--ux-hover-bd)!important}' +
    '.ux-btn.ux-hover-fg{color:var(--ux-hover-fg)!important}' +
    '.ux-btn:not([disabled]):active,.ux-btn.ux-press{transform:translateY(0) scale(.96);' +
    'box-shadow:0 2px 6px rgba(0,56,119,.15)}' +
    '.ux-btn:focus-visible{outline:3px solid #8AB4F8;outline-offset:2px}' +
    '.ux-ripple{position:absolute;border-radius:50%;pointer-events:none;z-index:-1;' +
    'background:currentColor;opacity:.25;transform:scale(0);animation:ux-ripple .55s ease-out forwards}' +
    '@keyframes ux-ripple{to{transform:scale(1);opacity:0}}' +
    '.ux-btn[aria-busy="true"]{pointer-events:none;opacity:.75;cursor:progress}' +
    '.ux-spin{display:inline-block;width:1em;height:1em;margin-right:.4em;vertical-align:-.15em;' +
    'border:2px solid currentColor;border-right-color:transparent;border-radius:50%;' +
    'animation:ux-spin .7s linear infinite}' +
    '@keyframes ux-spin{to{transform:rotate(360deg)}}' +
    '@media (prefers-reduced-motion:reduce){.ux-btn,.ux-btn:hover,.ux-btn:active,.ux-btn.ux-press' +
    '{transform:none!important;transition:none}.ux-ripple{display:none}.ux-spin{animation-duration:2s}}';

  var style = document.createElement('style');
  style.textContent = css;
  document.head.appendChild(style);

  // ---------- Tandai semua tombol ----------
  function tandai(root) {
    (root || document).querySelectorAll(SELECTOR).forEach(function (el) {
      if (el.classList.contains('ux-btn')) return;
      el.classList.add('ux-btn');
      // Hanya beri position:relative jika elemen belum diposisikan,
      // agar tombol yang memang absolute (mis. ikon mata di kolom password) tidak bergeser.
      if (getComputedStyle(el).position === 'static') el.classList.add('ux-rel');
    });
  }

  // ---------- Warna saat hover ----------
  var PRIMARY = [0, 56, 119];   // #003877, warna utama SIAMANG
  var DANGER  = [186, 26, 26];  // merah untuk tombol hapus/tolak

  function rgb(str) {
    var m = str && str.match(/rgba?\(([^)]+)\)/);
    if (!m) return null;
    var p = m[1].split(',').map(parseFloat);
    return { c: p.slice(0, 3), a: p.length > 3 ? p[3] : 1 };
  }
  function mix(a, b, t) { // campur warna a ke b sebanyak t (0–1)
    return a.map(function (v, i) { return Math.round(v + (b[i] - v) * t); });
  }
  function rgbaStr(c, a) { return 'rgba(' + c.join(',') + ',' + (a == null ? 1 : a) + ')'; }
  function terang(c) { return (0.299 * c[0] + 0.587 * c[1] + 0.114 * c[2]) / 255; }
  function kemerahan(c) { return c[0] > 140 && c[1] < 90 && c[2] < 90; }

  function warnaHover(el) {
    var st = getComputedStyle(el);
    var bg = rgb(st.backgroundColor);
    var fg = rgb(st.color);
    var bgAda = bg && bg.a > 0.05;

    // Tombol bahaya (teks merah, latar terang/transparan): latar jadi merah muda
    if (fg && kemerahan(fg.c) && (!bgAda || terang(bg.c) > 0.7)) {
      return { bg: '#FFDAD6', bd: rgbaStr(DANGER, 0.5), fg: '#93000A' };
    }
    // Tombol gelap (primary, hijau, merah tua): jadi lebih terang
    if (bgAda && terang(bg.c) < 0.55) {
      var t = mix(bg.c, [255, 255, 255], 0.18);
      return { bg: rgbaStr(t), bd: rgbaStr(t) };
    }
    // Tombol terang: diberi warna biru muda
    if (bgAda) {
      var b = mix(bg.c, PRIMARY, 0.14);
      return { bg: rgbaStr(b), bd: rgbaStr(mix(b, PRIMARY, 0.25)), fg: '#003877' };
    }
    // Tombol/tautan transparan
    return { bg: rgbaStr(PRIMARY, 0.1), bd: rgbaStr(PRIMARY, 0.25), fg: '#003877' };
  }

  document.addEventListener('mouseover', function (e) {
    var el = e.target.closest && e.target.closest('.ux-btn');
    if (!el || el.classList.contains('ux-hover') || el.disabled) return;
    if (el.contains(e.relatedTarget)) return;
    var w = warnaHover(el); // dihitung tiap kali, karena warna tombol bisa berubah (mis. tab aktif)
    el.style.setProperty('--ux-hover-bg', w.bg);
    el.style.setProperty('--ux-hover-bd', w.bd);
    el.classList.add('ux-hover');
    if (w.fg) {
      el.style.setProperty('--ux-hover-fg', w.fg);
      el.classList.add('ux-hover-fg');
    }
  });

  document.addEventListener('mouseout', function (e) {
    var el = e.target.closest && e.target.closest('.ux-btn');
    if (!el || el.contains(e.relatedTarget)) return;
    el.classList.remove('ux-hover', 'ux-hover-fg');
  });

  // ---------- Ripple ----------
  function ripple(el, x, y) {
    var rect = el.getBoundingClientRect();
    var size = Math.max(rect.width, rect.height) * 2;
    var dot  = document.createElement('span');
    dot.className = 'ux-ripple';
    dot.style.width = dot.style.height = size + 'px';
    dot.style.left = (x - rect.left - size / 2) + 'px';
    dot.style.top  = (y - rect.top - size / 2) + 'px';
    el.appendChild(dot);
    dot.addEventListener('animationend', function () { dot.remove(); });
  }

  document.addEventListener('pointerdown', function (e) {
    var el = e.target.closest('.ux-btn');
    if (!el || el.disabled || e.button !== 0) return;
    ripple(el, e.clientX, e.clientY);
  });

  // Keyboard (Enter / Spasi): efek tekan dan ripple dari tengah
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter' && e.key !== ' ') return;
    var el = document.activeElement;
    if (!el || !el.classList || !el.classList.contains('ux-btn') || el.disabled) return;
    var r = el.getBoundingClientRect();
    ripple(el, r.left + r.width / 2, r.top + r.height / 2);
    el.classList.add('ux-press');
    setTimeout(function () { el.classList.remove('ux-press'); }, 150);
  });

  // ---------- Status memproses saat form dikirim ----------
  // Didengarkan di document (setelah handler confirm() milik halaman),
  // jadi jika pengguna membatalkan konfirmasi, tombol tidak ikut "memproses".
  document.addEventListener('submit', function (e) {
    var form = e.target;

    if (form.dataset.uxSending === '1') {
      e.preventDefault(); // cegah kirim dua kali
      return;
    }
    if (e.defaultPrevented) return;

    form.dataset.uxSending = '1';

    var btn = e.submitter || form.querySelector('[type="submit"]');
    if (btn && btn.tagName === 'BUTTON') {
      // Sengaja tidak memakai "disabled": tombol disabled tidak ikut terkirim
      // dan bisa membuat formaction (mis. tombol Tolak) tidak terbaca.
      btn.setAttribute('aria-busy', 'true');
      var spin = document.createElement('span');
      spin.className = 'ux-spin';
      spin.setAttribute('aria-hidden', 'true');
      btn.prepend(spin);
    }
  });

  // Kembali dengan tombol Back browser: pulihkan tombol
  window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    document.querySelectorAll('form[data-ux-sending]').forEach(function (f) { delete f.dataset.uxSending; });
    document.querySelectorAll('.ux-spin').forEach(function (s) { s.remove(); });
    document.querySelectorAll('.ux-btn[aria-busy]').forEach(function (b) { b.removeAttribute('aria-busy'); });
    document.querySelectorAll('.ux-hover').forEach(function (b) { b.classList.remove('ux-hover', 'ux-hover-fg'); });
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { tandai(); });
  } else {
    tandai();
  }
})();
