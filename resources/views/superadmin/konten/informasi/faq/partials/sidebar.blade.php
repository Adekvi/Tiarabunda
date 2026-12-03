<aside class="g faq-aside">
    {{-- IDENTITAS MODUL --}}
    <section class="faq-module">
        <div class="faq-module__top">
            <div class="faq-module__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                    <path d="M12 17h.01" />
                </svg>
            </div>
            <span class="faq-eyebrow">PUSAT BANTUAN</span>
        </div>

        <h3>Informasi FAQ</h3>
        <p>
            Daftar pertanyaan yang sering diajukan calon mahasiswa maupun pengunjung terkait pendaftaran,
            akademik, dan layanan kampus.
        </p>

        <div class="faq-module__footer">
            <span>Modul Informasi</span>
            <span class="faq-module__dot"></span>
            <span>Halaman Landing</span>
        </div>
    </section>

    {{-- RINGKASAN STATISTIK --}}
    <section class="card faq-panel">
        <div class="faq-panel__head">
            <div>
                <span class="faq-eyebrow">STATISTIK</span>
                <h3>Ringkasan Data</h3>
                <p>Status visibilitas pertanyaan saat ini</p>
            </div>
            <span class="faq-panel__ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M3 3v18h18" />
                    <path d="M18 17V9" />
                    <path d="M13 17V5" />
                    <path d="M8 17v-3" />
                </svg>
            </span>
        </div>

        <div class="faq-stats">
            <div class="faq-stat">
                <span>Total FAQ</span>
                <strong>{{ $totalSemua }}</strong>
            </div>
            <div class="faq-stat is-ok">
                <span>Aktif</span>
                <strong>{{ $aktifCount }}</strong>
            </div>
            <div class="faq-stat is-err">
                <span>Nonaktif</span>
                <strong>{{ $nonaktifCount }}</strong>
            </div>
        </div>

        <div class="faq-callout">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 16v-4M12 8h.01" />
            </svg>
            <p>
                Hanya FAQ berstatus <strong>Aktif</strong> yang ditampilkan pada bagian tanya jawab di
                halaman depan.
            </p>
        </div>
    </section>

    {{-- PANDUAN PENGELOLAAN --}}
    <section class="card faq-panel">
        <div class="faq-panel__head">
            <div>
                <span class="faq-eyebrow">PANDUAN</span>
                <h3>Tata Kelola FAQ</h3>
                <p>Praktik terbaik penyusunan konten</p>
            </div>
            <span class="faq-panel__ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
            </span>
        </div>

        <div class="faq-guide-list">
            <div class="faq-guide-item">
                <span class="faq-guide-num">01</span>
                <div>
                    <strong>Pertanyaan singkat &amp; jelas</strong>
                    <p>Gunakan sudut pandang calon mahasiswa agar mudah dipahami.</p>
                </div>
            </div>

            <div class="faq-guide-item">
                <span class="faq-guide-num">02</span>
                <div>
                    <strong>Jawaban langsung ke inti</strong>
                    <p>Sertakan alur, syarat, atau tautan resmi bila diperlukan.</p>
                </div>
            </div>

            <div class="faq-guide-item">
                <span class="faq-guide-num">03</span>
                <div>
                    <strong>Atur nomor urutan</strong>
                    <p>Angka urutan terkecil akan muncul paling atas di halaman publik.</p>
                </div>
            </div>

            <div class="faq-guide-item">
                <span class="faq-guide-num">04</span>
                <div>
                    <strong>Nonaktifkan sementara</strong>
                    <p>Gunakan tombol ikon mata untuk menyembunyikan FAQ musiman (misal jadwal PMB) tanpa
                        menghapusnya.</p>
                </div>
            </div>
        </div>
    </section>
</aside>
