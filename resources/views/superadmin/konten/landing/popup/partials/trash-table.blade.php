<div class="card pop-card">
    <div class="pop-card__head">
        <h3>Arsip Slide Pop-up</h3>
        <span class="pop-count">{{ $popups->total() }} arsip</span>
    </div>

    <div class="pop-table-wrap">
        <table class="pop-table">
            <thead>
                <tr>
                    <th class="is-num">Urutan</th>
                    <th class="is-thumb">Gambar</th>
                    <th>Kategori &amp; Badge</th>
                    <th>Judul &amp; Deskripsi</th>
                    <th>Dihapus Pada</th>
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
                                <div class="pop-desc-cell">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($row->deskripsi), 75) }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <span class="pop-sub-cell">
                                {{ $row->deleted_at?->translatedFormat('d M Y, H:i') ?? '—' }}
                            </span>
                        </td>

                        <td class="is-actions">
                            <div class="pop-actions">
                                {{-- Pulihkan --}}
                                <form action="{{ route('superadmin.popup.restore', $row->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="pop-act is-icon is-ok" title="Pulihkan"
                                        aria-label="Pulihkan slide">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="1 4 1 10 7 10"></polyline>
                                            <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                                        </svg>
                                    </button>
                                </form>

                                {{-- Hapus Permanen --}}
                                <form action="{{ route('superadmin.popup.force-destroy', $row->id) }}" method="POST"
                                    data-confirm-title="Hapus Permanen"
                                    data-confirm-message="Hapus permanen slide '{{ $row->judul }}'? File gambar juga akan dihapus dan tidak dapat dikembalikan."
                                    data-confirm-btn="Hapus Permanen">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="pop-act is-icon is-danger" title="Hapus Permanen"
                                        aria-label="Hapus permanen slide">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path
                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                            </path>
                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    @include('superadmin.konten.landing.popup.partials.empty', [
                        'colspan' => 6,
                        'message' => 'Tidak ada slide di arsip terhapus.',
                    ])
                @endforelse
            </tbody>
        </table>
    </div>
</div>
