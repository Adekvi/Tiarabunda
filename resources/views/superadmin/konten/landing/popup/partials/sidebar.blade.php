<aside class="pop-aside">
    <div class="card pop-stat">
        <div class="pop-stat__head">
            <h3>Ringkasan Pop-up</h3>
            <p>Status data slide di database</p>
        </div>

        <div class="pop-stat__total">
            <div>
                <span class="pop-stat__val">{{ number_format($totalSemua, 0, ',', '.') }}</span>
                <span class="pop-stat__lbl">Total slide</span>
            </div>
            @if ($totalSemua > 0)
                <span class="pop-stat__pill">{{ $pAktif }}% terdaftar</span>
            @endif
        </div>

        <progress class="pop-progress" value="{{ $pAktif }}" max="100"
            aria-label="{{ $aktifCount }} terdaftar dan {{ $arsipCount }} diarsipkan"></progress>

        <div class="pop-stat__legend">
            <span><i class="d-ok"></i>Terdaftar <b>{{ $aktifCount }}</b></span>
            <span><i class="d-off"></i>Arsip <b>{{ $arsipCount }}</b></span>
        </div>
    </div>

    <div class="card pop-info-box">
        <h3>Tentang Welcome Pop-up</h3>
        <p>
            Pop-up tampil otomatis saat pengunjung membuka halaman utama landing (<strong>/</strong>)
            dalam bentuk slider per topik.
        </p>
    </div>

    <div class="card pop-info-box">
        <h3>Panduan Pengelolaan</h3>
        <ul class="pop-tips">
            <li>Slide urutan terkecil muncul sebagai layer pertama (default: PMB).</li>
            <li>Hanya slide berstatus <strong>Aktif</strong> yang tampil di landing.</li>
            <li>Data yang dihapus masuk ke <strong>Arsip Terhapus</strong> dan bisa dipulihkan.</li>
            <li>Cache landing otomatis diperbarui saat data disimpan atau diubah.</li>
        </ul>
    </div>
</aside>
