@props(['data' => []])

@php
    $slides = collect($data)->values();
@endphp

@if ($slides->isNotEmpty())
    <div class="wpop" id="welcome-popup" role="dialog" aria-modal="true" aria-labelledby="wpop-active-title" hidden>
        {{-- Backdrop Gelap + Balok Kaca Melayang --}}
        <div class="wpop__backdrop" data-wpop-close>
            <div class="wpop__ambient" aria-hidden="true"></div>
            <ul class="wpop__cubes" aria-hidden="true">
                @for ($c = 0; $c < 10; $c++)
                    <li></li>
                @endfor
            </ul>
        </div>

        {{-- Dialog Utama --}}
        <div class="wpop__dialog" role="document" data-wpop-slider>
            {{-- Lapisan Kotak-Kotak & Warna Pelangi Halus --}}
            <div class="wpop__dialog-fx" aria-hidden="true">
                <div class="wpop__dialog-rainbow"></div>
                <div class="wpop__dialog-grid"></div>
                <div class="wpop__dialog-tiles">
                    @for ($t = 0; $t < 6; $t++)
                        <span></span>
                    @endfor
                </div>
            </div>

            <button type="button" class="wpop__close" data-wpop-close aria-label="Tutup jendela informasi">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>

            <div class="wpop__topbar">
                <div class="wpop__dots" role="tablist" aria-label="Pilihan topik informasi">
                    @foreach ($slides as $i => $slide)
                        @php
                            $dotKat = $slide['kategori'] ?? 'info';
                        @endphp
                        <button type="button"
                            class="wpop__dot wpop__dot--{{ $dotKat }} {{ $i === 0 ? 'is-active' : '' }}"
                            role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            data-wpop-go="{{ $i }}">
                            <span class="wpop__dot-num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="wpop__dot-lbl">{{ $slide['badge'] ?: ucfirst($dotKat) }}</span>
                        </button>
                    @endforeach
                </div>

                @if ($slides->count() > 1)
                    <div class="wpop__nav">
                        <button type="button" class="wpop__arrow" data-wpop-prev aria-label="Slide sebelumnya">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </button>
                        <span class="wpop__counter" data-wpop-counter>1 / {{ $slides->count() }}</span>
                        <button type="button" class="wpop__arrow" data-wpop-next aria-label="Slide berikutnya">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            <div class="wpop__viewport">
                <div class="wpop__track" data-wpop-track>
                    @foreach ($slides as $i => $slide)
                        @php
                            $kat = $slide['kategori'] ?? 'info';
                            $hasMedia = !empty($slide['gambar']);
                            $rawDesc = trim((string) ($slide['deskripsi'] ?? ''));
                            $isHtmlDesc = $rawDesc !== '' && $rawDesc !== strip_tags($rawDesc);
                        @endphp

                        <article class="wpop__slide wpop__slide--{{ $kat }} {{ $i === 0 ? 'is-active' : '' }}"
                            data-wpop-slide="{{ $i }}" aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">

                            <div class="wpop__decor" aria-hidden="true"></div>

                            <div class="wpop__slide-grid {{ $hasMedia ? 'has-media' : '' }}">
                                <div class="wpop__slide-body">
                                    <div class="wpop__meta-row">
                                        <span class="wpop__badge">{{ $slide['badge'] ?: 'Informasi Kampus' }}</span>
                                    </div>

                                    <h2 class="wpop__title" id="{{ $i === 0 ? 'wpop-active-title' : '' }}">
                                        {{ $slide['judul'] }}
                                    </h2>

                                    @if ($rawDesc !== '')
                                        <div class="wpop__desc">
                                            @if ($isHtmlDesc)
                                                {!! $rawDesc !!}
                                            @else
                                                <p>{!! nl2br(e($rawDesc)) !!}</p>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="wpop__actions">
                                        @if (!empty($slide['url_tombol']) && !empty($slide['teks_tombol']))
                                            <a href="{{ $slide['url_tombol'] }}" class="wpop__btn-primary"
                                                @if (!empty($slide['buka_tab_baru'])) target="_blank" rel="noopener noreferrer" @endif>
                                                <span>{{ $slide['teks_tombol'] }}</span>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <line x1="5" y1="12" x2="19" y2="12" />
                                                    <polyline points="12 5 19 12 12 19" />
                                                </svg>
                                            </a>
                                        @endif

                                        @if (!empty($slide['url_sekunder']) && !empty($slide['teks_sekunder']))
                                            <a href="{{ $slide['url_sekunder'] }}" class="wpop__btn-ghost">
                                                {{ $slide['teks_sekunder'] }}
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                @if ($hasMedia)
                                    <div class="wpop__slide-media">
                                        <button type="button" class="wpop__media-btn"
                                            data-wpop-zoom="{{ $slide['gambar'] }}"
                                            data-wpop-zoom-title="{{ $slide['judul'] }}"
                                            aria-label="Perbesar brosur {{ $slide['judul'] }}">
                                            <img src="{{ $slide['gambar'] }}" alt="{{ $slide['judul'] }}"
                                                loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                                data-onerror="hide-parent">
                                            <span class="wpop__zoom-pill" aria-hidden="true">
                                                <svg width="14" height="14" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2.2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="15 3 21 3 21 9" />
                                                    <polyline points="9 21 3 21 3 15" />
                                                    <line x1="21" y1="3" x2="14"
                                                        y2="10" />
                                                    <line x1="3" y1="21" x2="10"
                                                        y2="14" />
                                                </svg>
                                                <span>Lihat Brosur Penuh</span>
                                            </span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="wpop__foot">
                <span class="wpop__hint">
                    Klik brosur untuk memperbesar atau gunakan panah untuk slide lainnya
                </span>
                <button type="button" class="wpop__skip" data-wpop-close>
                    Lanjutkan ke Beranda &rarr;
                </button>
            </div>
        </div>

        {{-- Lightbox Zoom Brosur --}}
        <div class="wpop-lightbox" id="wpop-lightbox" role="dialog" aria-modal="true"
            aria-label="Pratinjau brosur penuh" hidden>
            <div class="wpop-lightbox__backdrop" data-wpop-zoom-close></div>
            <div class="wpop-lightbox__stage">
                <button type="button" class="wpop-lightbox__close" data-wpop-zoom-close
                    aria-label="Tutup tampilan penuh">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                        stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
                <img src="" alt="" id="wpop-lightbox-img" class="wpop-lightbox__img">
                <p id="wpop-lightbox-caption" class="wpop-lightbox__caption"></p>
            </div>
        </div>
    </div>
@endif
