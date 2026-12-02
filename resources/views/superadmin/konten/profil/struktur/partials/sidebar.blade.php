@php
    $total = (int) ($stats['total'] ?? 0);
    $pct = fn($n) => $total > 0 ? (int) round(($n / $total) * 100) : 0;
    $pAktif = $pct($stats['aktif'] ?? 0);
    $pNon = $total > 0 ? 100 - $pAktif : 0;

    $statusRows = [
        [
            'lbl' => 'Pimpinan Puncak',
            'hint' => 'Unit tingkat atas (tanpa induk)',
            'val' => $stats['root_count'] ?? 0,
            'cls' => 'is-open',
            'icon' => 'M12 2l3 7h7l-5.5 4.2 2 7L12 16l-6.5 4.2 2-7L2 9h7z',
        ],
        [
            'lbl' => 'Dengan Foto',
            'hint' => 'Unit yang sudah memiliki foto pejabat',
            'val' => $stats['dengan_foto'] ?? 0,
            'cls' => 'is-wait',
            'icon' => 'M4 4h16v16H4zM8 10a2 2 0 100-4 2 2 0 000 4zM4 16l4-4 3 3 4-4 5 5',
        ],
        [
            'lbl' => 'Di Sampah',
            'hint' => 'Unit dihapus sementara',
            'val' => $stats['terhapus'] ?? 0,
            'cls' => 'is-soon',
            'icon' => 'M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6',
        ],
    ];
@endphp

<aside class="str-aside">
    <div class="card str-stat">
        <div class="str-stat__head">
            <h3>Statistik Struktur</h3>
            <p>Ringkasan hierarki &amp; kelengkapan</p>
        </div>

        <div class="str-stat__total">
            <div>
                <span class="str-stat__val">{{ number_format($total, 0, ',', '.') }}</span>
                <span class="str-stat__lbl">Total unit struktur</span>
            </div>
            @if ($total > 0)
                <span class="str-stat__pill">{{ $pAktif }}% aktif</span>
            @endif
        </div>

        <div class="str-stat__bar" role="img"
            aria-label="{{ $stats['aktif'] ?? 0 }} aktif dan {{ $stats['nonaktif'] ?? 0 }} nonaktif">
            <span class="str-stat__bar-ok" style="width:{{ $pAktif }}%"></span>
            <span class="str-stat__bar-off" style="width:{{ $pNon }}%"></span>
        </div>

        <div class="str-stat__legend">
            <span><i class="d-ok"></i>Aktif <b>{{ $stats['aktif'] ?? 0 }}</b></span>
            <span><i class="d-off"></i>Nonaktif <b>{{ $stats['nonaktif'] ?? 0 }}</b></span>
        </div>

        <div class="str-stat__sep"></div>

        <p class="str-stat__title">Komposisi Bagan</p>
        <ul class="str-stat__list">
            @foreach ($statusRows as $r)
                <li class="{{ $r['cls'] }}">
                    <span class="str-stat__ico" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $r['icon'] }}" />
                        </svg>
                    </span>
                    <span class="str-stat__meta">
                        <span class="str-stat__name">{{ $r['lbl'] }}</span>
                        <span class="str-stat__hint">{{ $r['hint'] }}</span>
                    </span>
                    <b class="str-stat__num">{{ $r['val'] }}</b>
                    <span class="str-stat__mini">
                        <i style="width:{{ $pct($r['val']) }}%"></i>
                    </span>
                </li>
            @endforeach
        </ul>

        @if (($stats['terhapus'] ?? 0) > 0)
            <div class="str-stat__alert" role="status">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3l10 18H2zM12 10v5M12 18h.01" />
                </svg>
                <span>Ada <strong>{{ $stats['terhapus'] }} unit</strong> di sampah.</span>
            </div>
        @endif

        <p class="str-stat__note">
            Dihitung dalam satu kueri agregasi dari seluruh data struktur.
        </p>
    </div>

    <div class="card">
        <h3 style="margin-bottom:10px;">Panduan Hierarki</h3>
        <ul class="str-tips">
            <li>Kosongkan <strong>Atasan / Induk</strong> untuk jabatan puncak (misal: Rektor).</li>
            <li>Pilih <strong>Atasan / Induk</strong> untuk menyusun cabang Wakil Rektor, Dekan, atau Kepala Biro.</li>
            <li><strong>Kunci Induk</strong> bersifat opsional sebagai pengenal unik saat integrasi kode/seeder.</li>
            <li>Foto otomatis dikonversi ke format ringan <strong>WebP</strong>.</li>
        </ul>
    </div>
</aside>
