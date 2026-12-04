@php
    $monthCount = $events->count();
    $lectureCount = $events->where('category', 'perkuliahan')->count();
    $examCount = $events->where('category', 'ujian')->count();
    $holidayCount = $events->where('is_holiday', true)->count();
    $todayKey = $today->toDateString();
    $hasTodayInGrid = collect($days)->contains('date', $todayKey);
@endphp

<x-dashboard.layout.app title="Kalender Akademik" page-title="Kalender Akademik">
    <div class="cal-wrap" id="academicCalendarApp" data-today="{{ $todayKey }}"
        data-default-ay="{{ $academicYearLabel }}">

        @if (session('ok'))
            <div class="cal-alert is-ok" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <span>{{ session('ok') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="cal-alert is-err" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <div>
                    <strong>Penyimpanan agenda tidak dapat diproses:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section class="card cal-hero">
            <div class="cal-hero__top">
                <div class="cal-hero__lead">
                    <div class="cal-hero__icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                            <path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01" />
                        </svg>
                    </div>
                    <div>
                        <div class="cal-hero__badges">
                            <span class="cal-eyebrow">KALENDER AKADEMIK UNIVERSITAS</span>
                            <span class="cal-pill is-pri">Tahun Akademik {{ $academicYearLabel }} ·
                                {{ $semesterLabel }}</span>
                        </div>
                        <h2>Agenda Perkuliahan, Evaluasi Studi &amp; Kegiatan Institusi</h2>
                        <p>
                            Tanggal hari ini: <strong>{{ $today->translatedFormat('l, d F Y') }}</strong>. Kelola jadwal
                            akademik resmi sebagai acuan sivitas akademika dan publikasi portal universitas.
                        </p>
                    </div>
                </div>

                <div class="cal-hero__actions">
                    <button type="button" class="btn gh cal-import-btn" id="calOpenImportBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        <span>Impor Excel</span>
                    </button>

                    <button type="button" class="btn cal-add-btn" id="calOpenCreateBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <span>Tambah Agenda Baru</span>
                    </button>
                </div>
            </div>

            <div class="cal-metrics">
                <div class="cal-metric">
                    <div class="cal-metric__head">
                        <span class="cal-metric__label">Total Agenda Bulan Ini</span>
                        <span class="cal-metric__icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </span>
                    </div>
                    <strong class="cal-metric__val">{{ $monthCount }}</strong>
                    <small class="cal-metric__sub">Kegiatan terjadwal pada
                        {{ $currentMonth->translatedFormat('F Y') }}</small>
                </div>

                <div class="cal-metric">
                    <div class="cal-metric__head">
                        <span class="cal-metric__label">Periode Perkuliahan</span>
                        <span class="cal-metric__icon is-pri" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                <path d="M6 12v5c3 3 9 3 12 0v-5" />
                            </svg>
                        </span>
                    </div>
                    <strong class="cal-metric__val is-pri">{{ $lectureCount }}</strong>
                    <small class="cal-metric__sub">Sesi kuliah, minggu tenang &amp; nilai</small>
                </div>

                <div class="cal-metric">
                    <div class="cal-metric__head">
                        <span class="cal-metric__label">Evaluasi &amp; Ujian</span>
                        <span class="cal-metric__icon is-warn" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                <path d="M9 14l2 2 4-4" />
                            </svg>
                        </span>
                    </div>
                    <strong class="cal-metric__val is-warn">{{ $examCount }}</strong>
                    <small class="cal-metric__sub">Pelaksanaan UTS, UAS &amp; ujian susulan</small>
                </div>

                <div class="cal-metric">
                    <div class="cal-metric__head">
                        <span class="cal-metric__label">Hari Libur &amp; Cuti</span>
                        <span class="cal-metric__icon is-err" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" />
                                <path
                                    d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
                            </svg>
                        </span>
                    </div>
                    <strong class="cal-metric__val is-err">{{ $holidayCount }}</strong>
                    <small class="cal-metric__sub">Hari libur nasional &amp; libur akademik</small>
                </div>
            </div>
        </section>

        <div class="cal-workspace">
            <div class="card cal-board">
                <div class="cal-board__bar">
                    <div class="cal-nav">
                        <a href="{{ route('superadmin.calendar', ['year' => $prevMonth->year, 'month' => $prevMonth->month]) }}"
                            class="cal-nav__btn" title="Bulan sebelumnya" aria-label="Bulan sebelumnya">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="15 18 9 12 15 6" />
                            </svg>
                        </a>

                        <div class="cal-nav__label">
                            <h3>{{ $currentMonth->translatedFormat('F Y') }}</h3>
                        </div>

                        <a href="{{ route('superadmin.calendar', ['year' => $nextMonth->year, 'month' => $nextMonth->month]) }}"
                            class="cal-nav__btn" title="Bulan berikutnya" aria-label="Bulan berikutnya">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </a>

                        <a href="{{ route('superadmin.calendar') }}" class="cal-today-btn">
                            Hari Ini
                        </a>
                    </div>

                    <div class="cal-search">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <input type="search" id="calSearchInput" placeholder="Cari judul agenda atau lokasi…"
                            autocomplete="off">
                    </div>
                </div>

                <div class="cal-chips" role="group" aria-label="Saring kategori agenda">
                    <button type="button" class="cal-chip is-active" data-cal-category="all">Semua Kategori</button>
                    @foreach ($categories as $cKey => $cMeta)
                        <button type="button" class="cal-chip is-{{ $cMeta['tone'] }}"
                            data-cal-category="{{ $cKey }}">
                            <i class="cal-dot is-{{ $cMeta['tone'] }}"></i>
                            <span>{{ $cMeta['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="cal-weekdays" aria-hidden="true">
                    <span>Senin</span>
                    <span>Selasa</span>
                    <span>Rabu</span>
                    <span>Kamis</span>
                    <span>Jumat</span>
                    <span class="is-wknd">Sabtu</span>
                    <span class="is-wknd">Minggu</span>
                </div>

                <div class="cal-grid" role="grid"
                    aria-label="Kalender akademik {{ $currentMonth->translatedFormat('F Y') }}">
                    @foreach ($days as $cell)
                        @php
                            $isSelected = $hasTodayInGrid
                                ? $cell['date'] === $todayKey
                                : $cell['is_current_month'] && $cell['day'] === 1;
                        @endphp
                        <button type="button"
                            class="cal-cell {{ $cell['is_current_month'] ? '' : 'is-outside' }} {{ $cell['is_today'] ? 'is-today' : '' }} {{ $cell['is_weekend'] ? 'is-weekend' : '' }} {{ $cell['has_holiday'] ? 'is-holiday' : '' }} {{ $isSelected ? 'is-selected' : '' }}"
                            data-cal-date="{{ $cell['date'] }}"
                            data-cal-date-label="{{ \Illuminate\Support\Carbon::parse($cell['date'])->translatedFormat('l, d F Y') }}">
                            <div class="cal-cell__top">
                                <span class="cal-cell__num">{{ $cell['day'] }}</span>
                                @if ($cell['is_today'])
                                    <span class="cal-cell__today-tag">Hari Ini</span>
                                @elseif ($cell['has_holiday'])
                                    <span class="cal-cell__libur-tag">Libur</span>
                                @endif
                            </div>

                            <div class="cal-cell__events">
                                @foreach ($cell['events']->take(3) as $ev)
                                    <span class="cal-pill-ev is-{{ $ev->category_tone }}"
                                        data-ev-cat="{{ $ev->category }}"
                                        data-ev-search="{{ strtolower($ev->title . ' ' . ($ev->location ?? '')) }}"
                                        title="{{ $ev->title }}">
                                        {{ $ev->title }}
                                    </span>
                                @endforeach

                                @if ($cell['events']->count() > 3)
                                    <span class="cal-more">+{{ $cell['events']->count() - 3 }} agenda lainnya</span>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <aside class="cal-side">
                <div class="card cal-panel">
                    <div class="cal-panel__head">
                        <div>
                            <span class="cal-eyebrow">RINCIAN HARIAN</span>
                            <h4 id="calSelectedDateLabel">{{ $today->translatedFormat('l, d F Y') }}</h4>
                        </div>
                        <button type="button" class="cal-mini-add" id="calAddOnSelectedBtn"
                            title="Tambahkan agenda pada tanggal ini">
                            + Tambah
                        </button>
                    </div>

                    <div id="calDayAgendaList" class="cal-day-list"></div>
                </div>

                <div class="card cal-panel cal-panel--fill">
                    <div class="cal-panel__head">
                        <div>
                            <span class="cal-eyebrow">JADWAL MENDATANG</span>
                            <h4>Agenda Akademik Terdekat</h4>
                        </div>
                    </div>

                    @if ($upcomingEvents->isEmpty())
                        <p class="cal-empty-text">Belum ada agenda akademik yang dijadwalkan dalam waktu dekat.</p>
                    @else
                        <div class="cal-upcoming-list">
                            @foreach ($upcomingEvents as $up)
                                <button type="button" class="cal-upcoming-item"
                                    data-jump-date="{{ $up->start_date->toDateString() }}">
                                    <span class="cal-dot is-{{ $up->category_tone }}"></span>
                                    <div class="cal-upcoming-item__body">
                                        <strong>{{ $up->title }}</strong>
                                        <small>
                                            {{ $up->start_date->translatedFormat('d M Y') }}
                                            @if (!$up->start_date->isSameDay($up->end_date))
                                                – {{ $up->end_date->translatedFormat('d M Y') }}
                                            @endif
                                            · {{ $up->category_label }}
                                        </small>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>

    <div class="cal-modal-backdrop" id="calEventModal" aria-hidden="true">
        <div class="card cal-modal" role="dialog" aria-modal="true" aria-labelledby="calModalTitle">
            <div class="cal-modal__head">
                <div>
                    <span class="cal-eyebrow" id="calModalEyebrow">PENJADWALAN BARU</span>
                    <h3 id="calModalTitle">Tambah Agenda Akademik</h3>
                </div>
                <button type="button" class="cal-close-btn" data-cal-close-modal aria-label="Tutup dialog">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('superadmin.calendar.store') }}" id="calEventForm"
                data-store-action="{{ route('superadmin.calendar.store') }}" class="cal-form">
                @csrf
                <input type="hidden" name="_method" id="calFormMethod" value="POST">

                <label class="cal-field">
                    <span>Nama Kegiatan / Agenda Akademik <em class="cal-req">*</em></span>
                    <input type="text" name="title" id="calInputTitle" class="cal-input" required
                        maxlength="160" placeholder="Contoh: Ujian Akhir Semester (UAS) Ganjil TA 2026/2027">
                </label>

                <div class="cal-form-grid">
                    <label class="cal-field">
                        <span>Kategori Agenda <em class="cal-req">*</em></span>
                        <select name="category" id="calInputCategory" class="cal-input" required>
                            @foreach ($categories as $cKey => $cMeta)
                                <option value="{{ $cKey }}">{{ $cMeta['label'] }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="cal-field">
                        <span>Tahun Akademik <em class="cal-req">*</em></span>
                        <input type="text" name="academic_year" id="calInputAcademicYear" class="cal-input"
                            value="{{ $academicYearLabel }}" required pattern="\d{4}/\d{4}" placeholder="2026/2027">
                    </label>

                    <label class="cal-field">
                        <span>Tanggal Mulai <em class="cal-req">*</em></span>
                        <input type="date" name="start_date" id="calInputStartDate" class="cal-input"
                            value="{{ $todayKey }}" required>
                    </label>

                    <label class="cal-field">
                        <span>Tanggal Selesai <em class="cal-req">*</em></span>
                        <input type="date" name="end_date" id="calInputEndDate" class="cal-input"
                            value="{{ $todayKey }}" required>
                    </label>
                </div>

                <div class="cal-form-grid">
                    <label class="cal-field">
                        <span>Periode Semester <em class="cal-req">*</em></span>
                        <select name="semester" id="calInputSemester" class="cal-input" required>
                            <option value="ganjil">Semester Ganjil</option>
                            <option value="genap">Semester Genap</option>
                            <option value="pendek">Semester Antara / Pendek</option>
                        </select>
                    </label>

                    <label class="cal-field">
                        <span>Lokasi / Unit Pelaksana</span>
                        <input type="text" name="location" id="calInputLocation" class="cal-input"
                            maxlength="140" placeholder="Contoh: Gedung Kuliah Terpadu / Portal SIAKAD">
                    </label>
                </div>

                <label class="cal-field">
                    <span>Deskripsi &amp; Keterangan Tambahan</span>
                    <textarea name="description" id="calInputDescription" class="cal-textarea" rows="3" maxlength="1000"
                        placeholder="Tuliskan rincian teknis pelaksanaan, ketentuan peserta, atau catatan penting lainnya"></textarea>
                </label>

                <div class="cal-checks">
                    <label class="cal-check">
                        <input type="checkbox" name="is_holiday" id="calInputHoliday" value="1">
                        <span>Tetapkan sebagai hari libur (kegiatan perkuliahan ditiadakan)</span>
                    </label>

                    <label class="cal-check">
                        <input type="checkbox" name="is_public" id="calInputPublic" value="1" checked>
                        <span>Publikasikan pada halaman Kalender Akademik Universitas</span>
                    </label>
                </div>

                <div class="cal-modal__foot">
                    <button type="button" class="btn gh" data-cal-close-modal>Batal</button>
                    <button type="submit" class="btn" id="calSubmitBtn">Simpan Agenda</button>
                </div>
            </form>
        </div>
    </div>

    @include('superadmin.calender.modal.delete')
    @include('superadmin.calender.modal.import')

    <script type="application/json" id="calEventsData">@json($eventsPayload)</script>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/css/user/kalender/calendar.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/js/user/kalender/calendar.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
