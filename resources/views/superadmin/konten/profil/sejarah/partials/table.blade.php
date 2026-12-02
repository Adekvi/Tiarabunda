<div class="tw sej-table-wrap">
    <table class="sej-table">
        <thead>
            <tr>
                <th class="is-num">#</th>
                <th class="is-cover">Sampul</th>
                <th class="is-title">Judul</th>
                <th class="is-summary">Ringkasan</th>
                <th class="is-ord">Urutan</th>
                <th class="is-status">Status</th>
                <th class="is-actions">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                @php
                    $sampulUrl = $item->sampul_url;
                    $jmlKronologi = is_array($item->kronologi) ? count($item->kronologi) : 0;
                    $ringkasan = trim(preg_replace('/\s+/', ' ', strip_tags((string) $item->isi)));
                @endphp
                <tr>
                    <td class="is-num">{{ $items->firstItem() + $loop->index }}</td>

                    <td class="is-cover">
                        @if ($sampulUrl)
                            <div class="sej-cover-thumb">
                                <img src="{{ $sampulUrl }}" alt="Sampul {{ $item->judhul ?? 'Sejarah' }}"
                                    loading="lazy">
                            </div>
                        @else
                            <div class="sej-cover-empty" title="Belum ada gambar sampul">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <polyline points="21 15 16 10 5 21" />
                                </svg>
                                <span>Kosong</span>
                            </div>
                        @endif
                    </td>

                    <td class="is-title">
                        <div class="sej-name">
                            <span class="sej-name__main">{{ $item->judhul ?? 'Tanpa Judul' }}</span>
                            <div class="sej-name__tags">
                                @if ($sampulUrl)
                                    <span class="sej-tag sej-tag--open">Ada Gambar</span>
                                @else
                                    <span class="sej-tag sej-tag--soon">Tanpa Gambar</span>
                                @endif

                                @if ($jmlKronologi > 0)
                                    <span class="sej-tag sej-tag--info">{{ $jmlKronologi }} Kronologi</span>
                                @endif
                            </div>
                        </div>
                    </td>

                    <td class="is-summary">
                        @if ($ringkasan !== '')
                            <p class="sej-summary-text" title="{{ \Illuminate\Support\Str::limit($ringkasan, 240) }}">
                                {{ $ringkasan }}
                            </p>
                        @else
                            <span class="sej-summary-empty">Belum ada ringkasan isi</span>
                        @endif
                    </td>

                    <td class="is-ord">{{ $item->urutan }}</td>

                    <td class="is-status">
                        <span class="sej-badge {{ $item->urip ? 'is-on' : 'is-off' }}">
                            <i aria-hidden="true"></i>
                            {{ $item->urip ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>

                    <td class="is-actions">
                        <div class="sej-actions" role="group" aria-label="Aksi untuk {{ $item->judhul }}">
                            <form method="POST" action="{{ route('superadmin.sejarah.toggle', $item) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="sej-act {{ $item->urip ? 'is-mute' : 'is-ok' }}"
                                    title="{{ $item->urip ? 'Nonaktifkan' : 'Aktifkan' }}"
                                    aria-label="{{ $item->urip ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    @if ($item->urip)
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M17.94 17.94A10.9 10.9 0 0 1 12 20c-5 0-9.27-3.11-11-8 1-2.9 2.9-5.2 5.4-6.5" />
                                            <path d="M1 1l22 22" />
                                            <path
                                                d="M9.9 4.24A10.9 10.9 0 0 1 12 4c5 0 9.27 3.11 11 8a11.7 11.7 0 0 1-2.2 3.2" />
                                            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                        </svg>
                                    @else
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    @endif
                                </button>
                            </form>

                            <a href="{{ route('superadmin.sejarah.edit', $item) }}" class="sej-act" title="Edit"
                                aria-label="Edit {{ $item->judhul }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                </svg>
                            </a>

                            <button type="button" class="sej-act is-danger" title="Hapus"
                                aria-label="Hapus {{ $item->judhul }}" data-modal-open
                                data-modal-action="{{ route('superadmin.sejarah.destroy', $item) }}"
                                data-modal-method="DELETE" data-modal-type="danger"
                                data-modal-title="Hapus konten sejarah?"
                                data-modal-message="Konten &laquo;{{ $item->judhul }}&raquo; akan dipindahkan ke sampah. Anda masih bisa memulihkannya nanti."
                                data-modal-confirm="Ya, hapus">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18" />
                                    <path d="M8 6V4h8v2" />
                                    <path d="M19 6l-1 14H6L5 6" />
                                    <path d="M10 11v6" />
                                    <path d="M14 11v6" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
