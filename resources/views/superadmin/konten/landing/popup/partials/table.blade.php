<div class="card pop-card">
    <div class="pop-card__head">
        <h3>Daftar Slide Pop-up</h3>
        <span class="pop-count">{{ $popups->total() }} data</span>
    </div>

    <div class="pop-table-wrap">
        <table class="pop-table">
            <thead>
                <tr>
                    <th class="is-num">Urutan</th>
                    <th class="is-thumb">Gambar</th>
                    <th>Kategori &amp; Badge</th>
                    <th>Judul &amp; Deskripsi</th>
                    <th>Tombol CTA</th>
                    <th class="is-status">Status</th>
                    <th class="is-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($popups as $row)
                    <tr>
                        <td class="is-num">
                            <strong>{{ $row->urutan }}</strong>
                        </td>

                        <td class="is-thumb">
                            @if ($row->gambar)
                                <img src="{{ asset('storage/' . $row->gambar) }}" alt="{{ $row->judul }}"
                                    class="pop-thumb" loading="lazy">
                            @else
                                <div class="pop-thumb-empty" aria-label="Tanpa gambar">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                        <polyline points="21 15 16 10 5 21"></polyline>
                                    </svg>
                                </div>
                            @endif
                        </td>

                        <td>
                            <span class="pop-tag">
                                {{ $kategoris[$row->kategori] ?? $row->kategori }}
                            </span>
                            @if ($row->badge)
                                <div class="pop-sub-cell">{{ $row->badge }}</div>
                            @endif
                        </td>

                        <td>
                            <div class="pop-title-cell">{{ $row->judul }}</div>
                            @if ($row->deskripsi)
                                <div class="pop-desc-cell" title="{{ strip_tags($row->deskripsi) }}">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($row->deskripsi), 75) }}
                                </div>
                            @endif
                        </td>

                        <td>
                            @if ($row->teks_tombol || $row->url_tombol)
                                <div class="pop-cta-item">
                                    <span class="pop-cta-lbl">
                                        {{ $row->teks_tombol ?: 'Tombol Utama' }}
                                        @if ($row->buka_tab_baru)
                                            <span class="pop-tab-ind" title="Buka di tab baru">↗</span>
                                        @endif
                                    </span>
                                    @if ($row->url_tombol)
                                        <div class="pop-cta-url" title="{{ $row->url_tombol }}">
                                            {{ $row->url_tombol }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if ($row->teks_sekunder || $row->url_sekunder)
                                <div class="pop-cta-item is-secondary">
                                    <span class="pop-cta-sub-lbl">
                                        {{ $row->teks_sekunder ?: 'Tombol Sekunder' }}
                                    </span>
                                    @if ($row->url_sekunder)
                                        <div class="pop-cta-url" title="{{ $row->url_sekunder }}">
                                            {{ $row->url_sekunder }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if (!$row->teks_tombol && !$row->url_tombol && !$row->teks_sekunder && !$row->url_sekunder)
                                <span class="pop-muted">—</span>
                            @endif
                        </td>

                        <td class="is-status">
                            @if ($row->is_active)
                                <span class="pop-badge is-on">Aktif</span>
                            @else
                                <span class="pop-badge is-off">Nonaktif</span>
                            @endif
                        </td>

                        <td class="is-actions">
                            <div class="pop-actions">
                                {{-- Toggle Aktif / Nonaktif --}}
                                <form action="{{ route('superadmin.popup.toggle', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="pop-act is-icon {{ $row->is_active ? 'is-mute' : 'is-ok' }}"
                                        title="{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                        aria-label="{{ $row->is_active ? 'Nonaktifkan slide' : 'Aktifkan slide' }}">
                                        @if ($row->is_active)
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94">
                                                </path>
                                                <path
                                                    d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19">
                                                </path>
                                                <line x1="1" y1="1" x2="23" y2="23">
                                                </line>
                                            </svg>
                                        @else
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        @endif
                                    </button>
                                </form>

                                {{-- Edit --}}
                                <a href="{{ route('superadmin.popup.edit', $row->id) }}"
                                    class="pop-act is-icon is-edit" title="Edit" aria-label="Edit slide">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </a>

                                {{-- Arsipkan --}}
                                <form action="{{ route('superadmin.popup.destroy', $row->id) }}" method="POST"
                                    data-confirm-title="Arsipkan Slide Pop-up"
                                    data-confirm-message="Pindahkan slide '{{ $row->judul }}' ke arsip terhapus?"
                                    data-confirm-btn="Ya, Arsipkan">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="pop-act is-icon is-danger" title="Arsipkan"
                                        aria-label="Arsipkan slide">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="21 8 21 21 3 21 3 8"></polyline>
                                            <rect x="1" y="3" width="22" height="5"></rect>
                                            <line x1="10" y1="12" x2="14" y2="12">
                                            </line>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    @include('superadmin.konten.landing.popup.partials.empty', [
                        'colspan' => 7,
                        'message' => 'Belum ada data slide pop-up.',
                    ])
                @endforelse
            </tbody>
        </table>
    </div>
</div>
