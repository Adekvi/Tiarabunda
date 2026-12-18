@props(['items' => []])

@php
    use Illuminate\Support\Str;

    $items = collect($items);

    $kategoriMeta = [
        'kampus' => ['label' => 'Fasilitas Kampus', 'short' => 'Kampus'],
        'laboratorium' => ['label' => 'Laboratorium', 'short' => 'Lab'],
        'prodi' => ['label' => 'Fasilitas Prodi', 'short' => 'Prodi'],
        'publik' => ['label' => 'Fasilitas Publik', 'short' => 'Publik'],
    ];

    $normalized = $items->map(function ($item) use ($kategoriMeta) {
        $rawKat = (string) data_get($item, 'kategori', 'kampus');
        $kat = array_key_exists($rawKat, $kategoriMeta) ? $rawKat : 'kampus';

        $nama = trim((string) (data_get($item, 'jeneng') ?? data_get($item, 'nama', '')));
        $rawDesc = (string) data_get($item, 'katrangan', '');
        $plainDesc = trim(
            preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($rawDesc), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '',
        );
        $excerpt = Str::limit($plainDesc, 130);

        $stripped = strip_tags($rawDesc, '<p><br><strong><b><em><i><ul><ol><li>');
        $safeHtml = trim(preg_replace('/<(\/?[a-z0-9]+)\b[^>]*>/i', '<$1>', $stripped) ?? '');

        $prodiSlug = trim((string) (data_get($item, 'prodi_tandha') ?? ''));
        $prodiNama = trim((string) (data_get($item, 'prodi_nama') ?? ''));
        $prodiUndhak = trim((string) (data_get($item, 'prodi_undhak') ?? ''));
        $prodiLabel = trim((string) (data_get($item, 'prodi_label') ?? ''));

        if ($kat === 'prodi' && $prodiLabel === '' && $prodiNama !== '') {
            $isProfesi =
                str_starts_with(mb_strtolower($prodiNama), 'pendidikan profesi') ||
                mb_strtolower($prodiUndhak) === 'bdn';
            $prodiLabel =
                $prodiUndhak !== '' &&
                !$isProfesi &&
                !str_starts_with(mb_strtolower($prodiNama), mb_strtolower($prodiUndhak))
                    ? "{$prodiUndhak} {$prodiNama}"
                    : $prodiNama;
        }

        if ($kat !== 'prodi') {
            $prodiSlug = '';
            $prodiLabel = '';
        }

        $thumbUrl = trim((string) (data_get($item, 'thumb_url') ?? (data_get($item, 'gambar_url') ?? '')));
        $fullUrl = trim((string) (data_get($item, 'gambar_url') ?? $thumbUrl));

        return (object) [
            'id' => data_get($item, 'id'),
            'tandha' => data_get($item, 'tandha'),
            'nama' => $nama,
            'kat' => $kat,
            'kat_label' => $kategoriMeta[$kat]['label'],
            'kat_short' => $kategoriMeta[$kat]['short'],
            'prodi_slug' => $prodiSlug,
            'prodi_label' => $prodiLabel,
            'excerpt' => $excerpt,
            'safe_html' => $safeHtml,
            'thumb_url' => $thumbUrl,
            'full_url' => $fullUrl,
            'search_text' => mb_strtolower(
                trim($nama . ' ' . $plainDesc . ' ' . $kategoriMeta[$kat]['label'] . ' ' . $prodiLabel),
            ),
        ];
    });

    $counts = [
        'all' => $normalized->count(),
        'kampus' => $normalized->where('kat', 'kampus')->count(),
        'laboratorium' => $normalized->where('kat', 'laboratorium')->count(),
        'prodi' => $normalized->where('kat', 'prodi')->count(),
        'publik' => $normalized->where('kat', 'publik')->count(),
    ];

    $prodiOptions = $normalized
        ->filter(fn($f) => $f->kat === 'prodi' && $f->prodi_slug !== '' && $f->prodi_label !== '')
        ->groupBy('prodi_slug')
        ->map(
            fn($group, $slug) => (object) [
                'slug' => $slug,
                'label' => $group->first()->prodi_label,
                'count' => $group->count(),
            ],
        )
        ->values();
@endphp

<section class="fsl" id="fsl-root">
    <div class="wrap fsl__wrap">

        <header class="fsl__intro rv">
            <p class="fsl__eyebrow">Sarana &amp; Prasarana</p>
            <h2 class="fsl__title">Fasilitas Kampus, Laboratorium, Program Studi &amp; Publik</h2>
            <p class="fsl__lead">
                Jelajahi laboratorium praktik, fasilitas penunjang kampus, dan sarana publik yang dirancang untuk
                mendukung pengalaman belajar mahasiswa secara optimal.
            </p>
        </header>

        @if ($normalized->isNotEmpty())
            <div class="fsl__toolbar rv">
                <div class="fsl__toolbar-top">
                    <div class="fsl__tabs" role="tablist" aria-label="Kategori fasilitas">
                        <button type="button" class="fsl__tab is-active" role="tab" aria-selected="true"
                            data-fsl-tab="all">
                            <span>Semua</span>
                            <span class="fsl__tab-count">{{ $counts['all'] }}</span>
                        </button>
                        <button type="button" class="fsl__tab" role="tab" aria-selected="false"
                            data-fsl-tab="kampus">
                            <span>Fasilitas Kampus</span>
                            <span class="fsl__tab-count">{{ $counts['kampus'] }}</span>
                        </button>
                        <button type="button" class="fsl__tab" role="tab" aria-selected="false"
                            data-fsl-tab="laboratorium">
                            <span>Laboratorium</span>
                            <span class="fsl__tab-count">{{ $counts['laboratorium'] }}</span>
                        </button>
                        <button type="button" class="fsl__tab" role="tab" aria-selected="false"
                            data-fsl-tab="prodi">
                            <span>Fasilitas Prodi</span>
                            <span class="fsl__tab-count">{{ $counts['prodi'] }}</span>
                        </button>
                        <button type="button" class="fsl__tab" role="tab" aria-selected="false"
                            data-fsl-tab="publik">
                            <span>Fasilitas Publik</span>
                            <span class="fsl__tab-count">{{ $counts['publik'] }}</span>
                        </button>
                    </div>

                    <div class="fsl__search">
                        <svg class="fsl__search-icon" viewBox="0 0 24 24" width="17" height="17" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M20 20l-3.5-3.5" />
                        </svg>
                        <input type="search" id="fsl-search" class="fsl__search-input"
                            placeholder="Cari laboratorium atau fasilitas…" aria-label="Cari fasilitas"
                            autocomplete="off">
                        <button type="button" id="fsl-search-clear" class="fsl__search-clear"
                            aria-label="Hapus pencarian" hidden>&times;</button>
                    </div>
                </div>

                @if ($prodiOptions->isNotEmpty())
                    <div class="fsl__prodi-bar" id="fsl-prodi-bar" hidden>
                        <span class="fsl__prodi-label">Program Studi</span>
                        <div class="fsl__prodi-chips" role="group" aria-label="Filter fasilitas per program studi">
                            <button type="button" class="fsl__chip is-active" data-fsl-prodi="all">
                                <span>Semua Prodi</span>
                                <span class="fsl__chip-count">{{ $counts['prodi'] }}</span>
                            </button>
                            @foreach ($prodiOptions as $opt)
                                <button type="button" class="fsl__chip" data-fsl-prodi="{{ $opt->slug }}">
                                    <span>{{ $opt->label }}</span>
                                    <span class="fsl__chip-count">{{ $opt->count }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="fsl__meta-row">
                <p class="fsl__meta-text" id="fsl-meta-text" aria-live="polite">
                    Menampilkan <strong>{{ $counts['all'] }}</strong> dari <strong>{{ $counts['all'] }}</strong>
                    fasilitas
                </p>
            </div>

            <div class="fsl__grid" id="fsl-grid">
                @foreach ($normalized as $item)
                    <article class="fsl__card" data-kategori="{{ $item->kat }}"
                        data-prodi="{{ $item->prodi_slug }}" data-title="{{ $item->nama }}"
                        data-kat-label="{{ $item->kat_label }}" data-prodi-label="{{ $item->prodi_label }}"
                        data-img-full="{{ $item->full_url }}" data-search="{{ $item->search_text }}">

                        <div class="fsl__media {{ $item->thumb_url ? '' : 'is-placeholder' }}">
                            <button type="button" class="fsl__media-btn" data-fsl-open
                                aria-label="Lihat detail {{ $item->nama }}">
                                @if ($item->thumb_url)
                                    <img src="{{ $item->thumb_url }}" alt="{{ $item->nama }}" loading="lazy"
                                        decoding="async">
                                @endif

                                <div class="fsl__fallback" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="38" height="38" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="3" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <path d="M21 15l-5-5L5 21" />
                                    </svg>
                                </div>

                                <span class="fsl__media-overlay" aria-hidden="true">
                                    <span class="fsl__zoom-pill">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="7" />
                                            <path d="M20 20l-3.5-3.5" />
                                            <path d="M11 8v6M8 11h6" />
                                        </svg>
                                        Lihat Detail
                                    </span>
                                </span>
                            </button>

                            <span class="fsl__cat-badge is-{{ $item->kat }}">{{ $item->kat_short }}</span>
                        </div>

                        <div class="fsl__body">
                            @if ($item->prodi_label !== '')
                                <span class="fsl__prodi-tag">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                    </svg>
                                    {{ $item->prodi_label }}
                                </span>
                            @endif

                            <h3 class="fsl__card-title">{{ $item->nama }}</h3>

                            <p class="fsl__card-desc">
                                {{ $item->excerpt !== '' ? $item->excerpt : 'Klik untuk melihat foto lengkap dan informasi fasilitas ini.' }}
                            </p>

                            <div class="fsl__card-foot">
                                <button type="button" class="fsl__cta" data-fsl-open>
                                    <span>Lihat Deskripsi</span>
                                    <span class="fsl__cta-arrow" aria-hidden="true">&rarr;</span>
                                </button>
                            </div>
                        </div>

                        <template class="fsl__desc-tpl">{!! $item->safe_html !!}</template>
                    </article>
                @endforeach
            </div>

            <div class="fsl__empty-filter" id="fsl-empty-filter" hidden>
                <div class="fsl__empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-3.5-3.5" />
                    </svg>
                </div>
                <h3 id="fsl-empty-title">Belum ada fasilitas di kategori ini</h3>
                <p id="fsl-empty-desc">Coba pilih kategori lain atau hapus kata kunci pencarian.</p>
                <button type="button" class="fsl__reset-btn" id="fsl-reset-btn">Tampilkan Semua Fasilitas</button>
            </div>
        @else
            <div class="fsl__empty rv">
                <h3>Belum ada fasilitas</h3>
                <p>Data fasilitas akan tampil setelah diisi melalui panel admin.</p>
            </div>
        @endif

    </div>
</section>

<div id="fsl-lightbox" class="fsl-modal" role="dialog" aria-modal="true" aria-labelledby="fsl-modal-title"
    aria-hidden="true" hidden>
    <div class="fsl-modal__dialog">
        <button type="button" class="fsl-modal__close" data-fsl-close aria-label="Tutup detail fasilitas">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                stroke-width="2.2" stroke-linecap="round">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>

        <div class="fsl-modal__media" id="fsl-modal-media">
            <img id="fsl-modal-img" src="" alt="">

            <div class="fsl-modal__fallback" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="52" height="52" fill="none" stroke="currentColor"
                    stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="3" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <path d="M21 15l-5-5L5 21" />
                </svg>
                <span>Foto belum tersedia</span>
            </div>

            <button type="button" class="fsl-modal__nav fsl-modal__nav--prev" id="fsl-prev"
                aria-label="Fasilitas sebelumnya">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                    stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6" />
                </svg>
            </button>

            <button type="button" class="fsl-modal__nav fsl-modal__nav--next" id="fsl-next"
                aria-label="Fasilitas berikutnya">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                    stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18l6-6-6-6" />
                </svg>
            </button>

            <span class="fsl-modal__counter" id="fsl-modal-counter">01 / 01</span>
        </div>

        <div class="fsl-modal__panel">
            <div class="fsl-modal__head">
                <div class="fsl-modal__badges">
                    <span class="fsl__cat-badge" id="fsl-modal-cat"></span>
                    <span class="fsl-modal__prodi" id="fsl-modal-prodi" hidden></span>
                </div>
                <h3 class="fsl-modal__title" id="fsl-modal-title"></h3>
            </div>

            <div class="fsl-modal__body">
                <div class="fsl-modal__desc" id="fsl-modal-desc"></div>
            </div>

            <div class="fsl-modal__foot">
                <span class="fsl-modal__hint">Gunakan tombol &larr; &rarr; untuk berpindah &middot; Esc untuk
                    tutup</span>
                <div class="fsl-modal__mob-nav" id="fsl-mob-nav">
                    <button type="button" class="fsl-modal__mob-btn" id="fsl-mob-prev">&larr; Sebelumnya</button>
                    <button type="button" class="fsl-modal__mob-btn" id="fsl-mob-next">Berikutnya &rarr;</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script @if (csp_nonce()) nonce="{{ csp_nonce() }}" @endif>
        (() => {
            const root = document.getElementById('fsl-root');
            const grid = document.getElementById('fsl-grid');
            const modal = document.getElementById('fsl-lightbox');
            if (!root || !grid || !modal) return;

            const tabs = [...root.querySelectorAll('[data-fsl-tab]')];
            const prodiBar = document.getElementById('fsl-prodi-bar');
            const prodiChips = [...root.querySelectorAll('[data-fsl-prodi]')];
            const cards = [...grid.querySelectorAll('.fsl__card')];
            const searchInput = document.getElementById('fsl-search');
            const searchClear = document.getElementById('fsl-search-clear');
            const metaText = document.getElementById('fsl-meta-text');
            const emptyBox = document.getElementById('fsl-empty-filter');
            const emptyTitle = document.getElementById('fsl-empty-title');
            const emptyDesc = document.getElementById('fsl-empty-desc');
            const resetBtn = document.getElementById('fsl-reset-btn');

            const modalMedia = document.getElementById('fsl-modal-media');
            const modalImg = document.getElementById('fsl-modal-img');
            const modalCat = document.getElementById('fsl-modal-cat');
            const modalProdi = document.getElementById('fsl-modal-prodi');
            const modalTitle = document.getElementById('fsl-modal-title');
            const modalDesc = document.getElementById('fsl-modal-desc');
            const modalCounter = document.getElementById('fsl-modal-counter');
            const prevBtn = document.getElementById('fsl-prev');
            const nextBtn = document.getElementById('fsl-next');
            const mobNav = document.getElementById('fsl-mob-nav');
            const mobPrev = document.getElementById('fsl-mob-prev');
            const mobNext = document.getElementById('fsl-mob-next');
            const closeBtn = modal.querySelector('[data-fsl-close]');

            const validTabs = new Set(tabs.map((t) => t.dataset.fslTab));
            const validProdis = new Set(prodiChips.map((c) => c.dataset.fslProdi));

            const params = new URLSearchParams(window.location.search);
            const initKat = params.get('kategori');
            const initProdi = params.get('prodi');

            let activeKat = validTabs.has(initKat) ? initKat : 'all';
            let activeProdi = activeKat === 'prodi' && validProdis.has(initProdi) ? initProdi : 'all';
            let query = '';
            let visibleCards = cards.slice();
            let currentIdx = -1;
            let lastTrigger = null;

            root.addEventListener(
                'error',
                (e) => {
                    const img = e.target;
                    if (!img || img.tagName !== 'IMG') return;
                    img.closest('.fsl__media')?.classList.add('is-placeholder');
                    img.remove();
                },
                true,
            );

            modalImg?.addEventListener('error', () => {
                modalMedia?.classList.add('is-placeholder');
                if (modalImg) modalImg.hidden = true;
            });

            const syncUrl = () => {
                const url = new URL(window.location.href);
                if (activeKat === 'all') {
                    url.searchParams.delete('kategori');
                    url.searchParams.delete('prodi');
                } else {
                    url.searchParams.set('kategori', activeKat);
                    if (activeKat === 'prodi' && activeProdi !== 'all') {
                        url.searchParams.set('prodi', activeProdi);
                    } else {
                        url.searchParams.delete('prodi');
                    }
                }
                window.history.replaceState({}, '', url);
            };

            const applyFilter = (updateHistory = true) => {
                const q = query.trim().toLowerCase();

                tabs.forEach((tab) => {
                    const on = tab.dataset.fslTab === activeKat;
                    tab.classList.toggle('is-active', on);
                    tab.setAttribute('aria-selected', String(on));
                });

                if (prodiBar) {
                    prodiBar.hidden = activeKat !== 'prodi';
                }

                prodiChips.forEach((chip) => {
                    chip.classList.toggle('is-active', chip.dataset.fslProdi === activeProdi);
                });

                if (searchClear) {
                    searchClear.hidden = q === '';
                }

                visibleCards = [];
                cards.forEach((card) => {
                    const matchKat = activeKat === 'all' || card.dataset.kategori === activeKat;
                    const matchProdi =
                        activeKat !== 'prodi' || activeProdi === 'all' || card.dataset.prodi ===
                        activeProdi;
                    const matchSearch = q === '' || (card.dataset.search || '').includes(q);
                    const show = matchKat && matchProdi && matchSearch;

                    card.hidden = !show;
                    if (show) {
                        visibleCards.push(card);
                        card.classList.remove('is-re-entering');
                        void card.offsetWidth;
                        card.classList.add('is-re-entering');
                    }
                });

                if (metaText) {
                    metaText.replaceChildren();
                    const s1 = document.createElement('strong');
                    s1.textContent = String(visibleCards.length);
                    const s2 = document.createElement('strong');
                    s2.textContent = String(cards.length);
                    metaText.append('Menampilkan ', s1, ' dari ', s2, ' fasilitas');
                }

                const isEmpty = visibleCards.length === 0;
                grid.hidden = isEmpty;
                if (emptyBox) {
                    emptyBox.hidden = !isEmpty;
                    if (emptyTitle && emptyDesc) {
                        if (q !== '') {
                            emptyTitle.textContent = `Tidak ada hasil untuk "${query.trim()}"`;
                            emptyDesc.textContent = 'Coba gunakan kata kunci lain atau pilih tab kategori Semua.';
                        } else {
                            emptyTitle.textContent = 'Belum ada fasilitas pada kategori ini';
                            emptyDesc.textContent =
                                'Data fasilitas untuk kategori ini akan tampil setelah ditambahkan melalui panel admin.';
                        }
                    }
                }

                if (updateHistory) syncUrl();
            };

            const renderModalItem = (idx) => {
                if (!visibleCards.length) return;
                currentIdx = ((idx % visibleCards.length) + visibleCards.length) % visibleCards.length;
                const card = visibleCards[currentIdx];

                const kat = card.dataset.kategori || 'kampus';
                const katLabel = card.dataset.katLabel || 'Fasilitas Kampus';
                const prodiLabel = card.dataset.prodiLabel || '';
                const title = card.dataset.title || '';
                const imgFull = card.dataset.imgFull || '';

                if (modalCat) {
                    modalCat.className = `fsl__cat-badge is-${kat}`;
                    modalCat.textContent = katLabel;
                }

                if (modalProdi) {
                    if (prodiLabel) {
                        modalProdi.textContent = prodiLabel;
                        modalProdi.hidden = false;
                    } else {
                        modalProdi.textContent = '';
                        modalProdi.hidden = true;
                    }
                }

                if (modalTitle) {
                    modalTitle.textContent = title;
                }

                if (modalDesc) {
                    const tpl = card.querySelector('.fsl__desc-tpl');
                    modalDesc.replaceChildren();
                    if (tpl && tpl.content && tpl.content.textContent.trim() !== '') {
                        modalDesc.appendChild(tpl.content.cloneNode(true));
                    } else {
                        const fallbackP = document.createElement('p');
                        fallbackP.textContent = 'Deskripsi detail untuk fasilitas ini belum tersedia.';
                        modalDesc.appendChild(fallbackP);
                    }
                    if (modalDesc.parentElement) modalDesc.parentElement.scrollTop = 0;
                }

                if (modalImg && modalMedia) {
                    if (imgFull) {
                        modalMedia.classList.remove('is-placeholder');
                        modalImg.hidden = false;
                        modalImg.alt = title;
                        modalImg.src = imgFull;
                    } else {
                        modalImg.removeAttribute('src');
                        modalImg.hidden = true;
                        modalMedia.classList.add('is-placeholder');
                    }
                }

                const total = visibleCards.length;
                const pad = (n) => String(n).padStart(2, '0');
                if (modalCounter) {
                    modalCounter.textContent = `${pad(currentIdx + 1)} / ${pad(total)}`;
                }

                const hasMultiple = total > 1;
                if (prevBtn) prevBtn.hidden = !hasMultiple;
                if (nextBtn) nextBtn.hidden = !hasMultiple;
                if (mobNav) mobNav.hidden = !hasMultiple;
            };

            const openModal = (card, triggerEl) => {
                const idx = visibleCards.indexOf(card);
                if (idx === -1) return;

                lastTrigger = triggerEl || card.querySelector('[data-fsl-open]');
                renderModalItem(idx);

                modal.hidden = false;
                modal.setAttribute('aria-hidden', 'false');
                requestAnimationFrame(() => modal.classList.add('is-open'));
                document.body.classList.add('fsl-modal-open');
                closeBtn?.focus({
                    preventScroll: true
                });
            };

            const closeModal = () => {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('fsl-modal-open');

                setTimeout(() => {
                    if (!modal.classList.contains('is-open')) {
                        modal.hidden = true;
                    }
                }, 200);

                lastTrigger?.focus?.({
                    preventScroll: true
                });
            };

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    activeKat = tab.dataset.fslTab;
                    if (activeKat !== 'prodi') activeProdi = 'all';
                    applyFilter(true);
                });
            });

            prodiChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    activeProdi = chip.dataset.fslProdi;
                    applyFilter(true);
                });
            });

            searchInput?.addEventListener('input', () => {
                query = searchInput.value;
                applyFilter(false);
            });

            searchClear?.addEventListener('click', () => {
                query = '';
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
                applyFilter(false);
            });

            resetBtn?.addEventListener('click', () => {
                activeKat = 'all';
                activeProdi = 'all';
                query = '';
                if (searchInput) searchInput.value = '';
                applyFilter(true);
            });

            grid.addEventListener('click', (e) => {
                const card = e.target.closest('.fsl__card');
                if (!card || e.target.closest('a')) return;
                openModal(card, e.target.closest('[data-fsl-open]'));
            });

            modal.addEventListener('click', (e) => {
                if (e.target === modal || e.target.closest('[data-fsl-close]')) {
                    closeModal();
                }
            });

            prevBtn?.addEventListener('click', () => renderModalItem(currentIdx - 1));
            nextBtn?.addEventListener('click', () => renderModalItem(currentIdx + 1));
            mobPrev?.addEventListener('click', () => renderModalItem(currentIdx - 1));
            mobNext?.addEventListener('click', () => renderModalItem(currentIdx + 1));

            document.addEventListener('keydown', (e) => {
                if (!modal.classList.contains('is-open')) return;
                if (e.key === 'Escape') closeModal();
                else if (e.key === 'ArrowLeft' && visibleCards.length > 1) renderModalItem(currentIdx - 1);
                else if (e.key === 'ArrowRight' && visibleCards.length > 1) renderModalItem(currentIdx + 1);
            });

            applyFilter(false);
        })();
    </script>
@endpush
