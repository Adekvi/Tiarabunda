<?php

return [

    /*
    | Nama field yang berisi HTML dan dirender mentah ({!! !!}) di halaman publik.
    | Nilainya disanitasi (allowlist) oleh middleware SanitizeAdminInput saat disimpan.
    | Tambahkan nama field baru di sini jika membuat form konten baru.
    */
    'html_fields' => [
        'katrangan',
        'isi',
        'wangsulan',
        'syarat',
        'langkah',
        'syarat_html',
        'langkah_html',
        'syarat_text',
        'langkah_text',
        'riwayat',
        'sambutan',
    ],

    /*
    | Proxy tepercaya (mis. Cloudflare) agar $request->ip() = IP pengunjung asli,
    | sehingga rate limit per-IP bekerja. Isi '*' atau daftar IP dipisah koma.
    | AKTIFKAN HANYA jika server asal sudah dikunci agar hanya menerima trafik proxy
    | (jika tidak, header X-Forwarded-For bisa dipalsukan untuk menghindari rate limit).
    */
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    /*
    | Rahasia bersama dengan Cloudflare (header X-Origin-Auth, lihat RequireOriginSecret).
    | Kosong = pengecekan nonaktif. Buat: openssl rand -hex 32
    */
    'origin_secret' => env('ORIGIN_SECRET'),

    /*
    | Peluncuran bertahap: daftar host (dipisah koma) yang WAJIB membawa rahasia di atas.
    | Kosong = semua host dikunci. Isi hanya domain yang SUDAH lewat Cloudflare, mis.
    | ORIGIN_SECRET_HOSTS=contoh.web.id ; kosongkan setelah semua domain beralih.
    | Catatan: ini fase transisi, karena header Host bisa dipalsukan oleh penyerang.
    */
    'origin_secret_hosts' => env('ORIGIN_SECRET_HOSTS'),

    /*
    |--------------------------------------------------------------------------
    | HSTS (Strict-Transport-Security)
    |--------------------------------------------------------------------------
    | includeSubDomains & preload baru masuk akal diaktifkan di domain UTAMA
    | setelah semua subdomain (mail., cpanel., dst) dipastikan jalan di HTTPS.
    | Jangan nyalakan dulu selama masih di domain add-on untuk uji coba, dan
    | preload nyaris tidak bisa di-rollback (perlu request manual ke
    | hstspreload.org untuk dihapus), jadi default-nya mati.
    */
    'hsts' => [
        'include_subdomains' => (bool) env('HSTS_INCLUDE_SUBDOMAINS', false),
        'preload'            => (bool) env('HSTS_PRELOAD', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin-Embedder-Policy
    |--------------------------------------------------------------------------
    | Project ini memuat iframe Google Maps (lokasi.blade.php) yang tidak
    | mengirim header COEP/CORP sendiri. Mode 'require-corp' akan memblokir
    | iframe tsb. Mode 'credentialless' tetap mengaktifkan cross-origin
    | isolation tanpa mensyaratkan header dari pihak ketiga, jadi lebih aman
    | dipakai di sini. Set null (string 'null' di .env) untuk mematikan
    | header ini sama sekali bila ternyata masih mengganggu.
    */
    'coep' => env('COEP_POLICY', 'credentialless'),

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin-Resource-Policy
    |--------------------------------------------------------------------------
    */
    'corp' => env('CORP_POLICY', 'same-origin'),

    /*
    |--------------------------------------------------------------------------
    | CSP Reporting
    |--------------------------------------------------------------------------
    */
    'csp_report' => [
        'enabled' => (bool) env('CSP_REPORT_ENABLED', true),
        'uri'     => env('CSP_REPORT_URI', '/csp-report'),
    ],

];
