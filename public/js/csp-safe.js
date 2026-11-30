/*!
 * csp-safe.js — pengganti handler inline (onclick/onsubmit/onchange/onerror/onmouseover)
 * agar halaman patuh CSP ketat (script-src 'self' + nonce, tanpa 'unsafe-inline').
 * Berkas ini sendiri dimuat dari origin yang sama, jadi diizinkan CSP.
 *
 * Atribut yang didukung:
 *   data-confirm="Pesan"            pada <form> atau <button>/<a>: minta konfirmasi sebelum lanjut
 *   data-autosubmit                 pada <select>/<input>: kirim form saat nilainya berubah
 *   data-click-target="idElemen"    klik elemen ini memicu klik elemen lain
 *   data-dismiss="parent"           klik elemen ini menghapus induknya (atau data-dismiss=".selektor"
 *                                   untuk menghapus leluhur terdekat yang cocok), mis. tombol tutup notifikasi
 *   data-onerror="nama-aksi"        pada <img>: fallback saat gambar gagal dimuat
 *       aksi: hide-parent | placeholder | show-next-grid | show-next-flex |
 *             empty-remove | empty | hide-closest (+ data-onerror-selector=".kelas")
 */
(function () {
  'use strict';

  /* 1) Konfirmasi */
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form && form.matches && form.matches('form[data-confirm]')
        && !window.confirm(form.getAttribute('data-confirm'))) {
      e.preventDefault();
    }
  });

  document.addEventListener('click', function (e) {
    var el = e.target && e.target.closest ? e.target.closest('[data-confirm]') : null;
    if (!el || el.tagName === 'FORM') { return; }
    if (!window.confirm(el.getAttribute('data-confirm'))) {
      e.preventDefault();
      e.stopPropagation();
    }
  });

  /* 2) Kirim form otomatis saat berubah (perilaku sama dengan this.form.submit()) */
  document.addEventListener('change', function (e) {
    var el = e.target;
    if (el && el.hasAttribute && el.hasAttribute('data-autosubmit') && el.form) {
      el.form.submit();
    }
  });

  /* 3) Klik memicu elemen lain (mis. tombol "Pilih dari Perangkat" -> input file) */
  document.addEventListener('click', function (e) {
    var t = e.target && e.target.closest ? e.target.closest('[data-click-target]') : null;
    if (!t) { return; }
    var target = document.getElementById(t.getAttribute('data-click-target'));
    if (target) { target.click(); }
  });

  /* 3b) Tutup/hapus elemen (mis. tombol x pada notifikasi) */
  document.addEventListener('click', function (e) {
    var t = e.target && e.target.closest ? e.target.closest('[data-dismiss]') : null;
    if (!t) { return; }
    var rule = t.getAttribute('data-dismiss');
    var node = null;
    try { node = rule === 'parent' ? t.parentElement : t.closest(rule); } catch (err) { node = null; }
    if (node) { node.remove(); }
  });

  /* 4) Fallback gambar rusak */
  function hide(el) { if (el) { el.style.display = 'none'; } }
  function addClass(el, c) { if (el) { el.classList.add(c); } }
  function show(el, display) { if (el) { el.style.display = display; } }

  var FALLBACKS = {
    'hide-parent':    function (img) { hide(img.parentElement); },
    'placeholder':    function (img) { hide(img); addClass(img.parentElement, 'is-placeholder'); },
    'show-next-grid': function (img) { hide(img); show(img.nextElementSibling, 'grid'); },
    'show-next-flex': function (img) { hide(img); show(img.nextElementSibling, 'flex'); },
    'empty-remove':   function (img) { addClass(img.parentElement, 'is-empty'); img.remove(); },
    'empty':          function (img) { addClass(img.parentElement, 'is-empty'); },
    'hide-closest':   function (img) {
      var sel = img.getAttribute('data-onerror-selector');
      hide(sel ? img.closest(sel) : null);
    }
  };

  function applyFallback(img) {
    if (!img || img.tagName !== 'IMG' || img.__fallbackDone) { return; }
    var fn = FALLBACKS[img.getAttribute('data-onerror')];
    if (fn) { img.__fallbackDone = true; fn(img); }
  }

  // Event 'error' pada gambar tidak menggelembung, jadi ditangkap di fase capture.
  document.addEventListener('error', function (e) { applyFallback(e.target); }, true);

  // Gambar yang sudah gagal SEBELUM script ini berjalan.
  function scan() {
    var imgs = document.querySelectorAll('img[data-onerror]');
    for (var i = 0; i < imgs.length; i++) {
      var img = imgs[i];
      var src = img.getAttribute('src') || '';
      // Gambar loading="lazy" yang belum dimuat juga terlihat complete + lebar 0, jadi
      // dilewati; kegagalannya tetap tertangkap oleh listener 'error' di atas.
      if (img.getAttribute('loading') === 'lazy') { continue; }
      if (src && !/\.svg(\?|#|$)/i.test(src) && src.indexOf('data:image/svg') !== 0
          && img.complete && img.naturalWidth === 0) {
        applyFallback(img);
      }
    }
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', scan); } else { scan(); }
  window.addEventListener('load', scan);
})();
