<div class="tw str-table-wrap">
    <table class="str-table">
        <thead>
            <tr>
                <th class="is-num">#</th>
                <th>Jabatan &amp; Pejabat</th>
                <th>Induk / Atasan</th>
                <th class="is-ord">Urutan</th>
                <th class="is-status">Status</th>
                <th class="is-actions">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                @php
                    $fotoUrl = $item->foto_url;
                    $inisialSource = $item->jeneng ?: $item->judhul ?: 'S';
                    $inisial = mb_strtoupper(mb_substr(trim($inisialSource), 0, 1));
                @endphp
                <tr>
                    <td class="is-num">{{ $items->firstItem() + $loop->index }}</td>

                    <td>
                        <div class="str-profile">
                            <div class="str-avatar {{ $item->parent_id === null ? 'is-root' : '' }}">
                                @if ($fotoUrl)
                                    <img src="{{ $fotoUrl }}" alt="{{ $item->jeneng ?? $item->judhul }}"
                                        loading="lazy">
                                @else
                                    <span class="str-avatar__initial">{{ $inisial }}</span>
                                @endif
                            </div>

                            <div class="str-info">
                                <span class="str-info__title">{{ $item->judhul ?? 'Tanpa Jabatan' }}</span>
                                <span class="str-info__person">
                                    {{ $item->jeneng ?: 'Belum ada nama pejabat' }}
                                </span>

                                <div class="str-info__tags">
                                    @if ($item->parent_id === null)
                                        <span class="str-tag str-tag--root">Puncak</span>
                                    @endif

                                    @if (($item->children_count ?? 0) > 0)
                                        <span class="str-tag str-tag--sub">{{ $item->children_count }} Bawahan</span>
                                    @endif

                                    @if ($item->kunci_induk)
                                        <code class="str-code">{{ $item->kunci_induk }}</code>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>

                    <td>
                        @if ($item->parent)
                            <div class="str-parent">
                                <span class="str-parent__title">{{ $item->parent->judhul }}</span>
                                @if ($item->parent->jeneng)
                                    <small class="str-parent__person">{{ $item->parent->jeneng }}</small>
                                @endif
                            </div>
                        @else
                            <span class="str-parent-root">— Pimpinan Puncak</span>
                        @endif
                    </td>

                    <td class="is-ord">{{ $item->urutan }}</td>

                    <td class="is-status">
                        <span class="str-badge {{ $item->urip ? 'is-on' : 'is-off' }}">
                            <i aria-hidden="true"></i>
                            {{ $item->urip ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>

                    <td class="is-actions">
                        <div class="str-actions" role="group" aria-label="Aksi untuk {{ $item->judhul }}">
                            <a href="{{ route('superadmin.struktur.edit', $item) }}" class="str-act" title="Edit">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                </svg>
                            </a>

                            <form method="POST" action="{{ route('superadmin.struktur.toggle', $item) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="str-act {{ $item->urip ? 'is-mute' : 'is-ok' }}"
                                    title="{{ $item->urip ? 'Nonaktifkan' : 'Aktifkan' }}">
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

                            <button type="button" class="str-act is-danger" title="Hapus" data-modal-open
                                data-modal-action="{{ route('superadmin.struktur.destroy', $item) }}"
                                data-modal-method="DELETE" data-modal-type="danger"
                                data-modal-title="Hapus Unit Struktur?"
                                data-modal-message='Unit "{{ $item->judhul }}" akan dipindahkan ke sampah.'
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
