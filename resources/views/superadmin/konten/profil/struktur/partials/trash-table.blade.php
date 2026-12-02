@if ($items->isEmpty())
    <div class="str-empty">
        <div class="str-empty__ring" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18" />
                <path d="M8 6V4h8v2" />
                <path d="M19 6l-1 14H6L5 6" />
            </svg>
        </div>
        <h3 class="str-empty__title">Sampah kosong</h3>
        <p class="str-empty__desc">
            Tidak ada unit struktur yang dihapus. Item yang Anda hapus akan muncul di sini.
        </p>
        <a href="{{ route('superadmin.struktur.index') }}" class="btn gh">
            &larr; Kembali ke daftar
        </a>
    </div>
@else
    <div class="str-trash-toolbar">
        <div class="str-trash-toolbar__info">
            <span class="str-trash-toolbar__title">Unit terhapus</span>
            <span class="str-trash-toolbar__desc">Pulihkan ke bagan struktur, atau hapus permanen.</span>
        </div>
        <button type="button" class="btn btn-danger btn-danger--outline" data-modal-open data-modal-type="danger"
            data-modal-title="Kosongkan sampah?"
            data-modal-message="SEMUA unit di sampah akan dihapus permanen beserta fotonya. Tindakan ini tidak dapat dibatalkan."
            data-modal-confirm="Ya, kosongkan" data-modal-action="{{ route('superadmin.struktur.empty-trash') }}"
            data-modal-method="DELETE">
            Kosongkan sampah
        </button>
    </div>

    <div class="str-table-wrap">
        <table class="str-table str-table--trashed">
            <thead>
                <tr>
                    <th class="is-num">#</th>
                    <th>Unit Terhapus</th>
                    <th>Induk Sebelumnya</th>
                    <th>Dihapus</th>
                    <th class="is-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    @php
                        $fotoUrl = $item->foto_url;
                        $inisial = mb_strtoupper(mb_substr(trim($item->jeneng ?: $item->judhul ?: 'S'), 0, 1));
                    @endphp
                    <tr>
                        <td class="is-num">{{ $items->firstItem() + $loop->index }}</td>

                        <td>
                            <div class="str-profile">
                                <div class="str-avatar">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="{{ $item->jeneng ?? $item->judhul }}"
                                            loading="lazy">
                                    @else
                                        <span class="str-avatar__initial">{{ $inisial }}</span>
                                    @endif
                                </div>
                                <div class="str-info">
                                    <span class="str-info__title">{{ $item->judhul ?? 'Tanpa Jabatan' }}</span>
                                    <span class="str-info__person">{{ $item->jeneng ?: 'Tanpa nama pejabat' }}</span>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="str-info__person">{{ $item->parent?->judhul ?? '— Pimpinan Puncak' }}</span>
                        </td>

                        <td>
                            @if ($item->deleted_at)
                                <div class="str-trash-time">
                                    <time datetime="{{ $item->deleted_at->toIso8601String() }}">
                                        {{ $item->deleted_at->diffForHumans() }}
                                    </time>
                                    <small>{{ $item->deleted_at->translatedFormat('d M Y') }}</small>
                                </div>
                            @else
                                <span style="color:var(--mut);">—</span>
                            @endif
                        </td>

                        <td class="is-actions">
                            <div class="str-actions">
                                <form method="POST" action="{{ route('superadmin.struktur.restore', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="str-act is-ok" title="Pulihkan">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                            <path d="M3 3v5h5" />
                                        </svg>
                                    </button>
                                </form>

                                <button type="button" class="str-act is-danger" title="Hapus permanen" data-modal-open
                                    data-modal-type="danger" data-modal-title="Hapus permanen?"
                                    data-modal-message='Unit "{{ $item->judhul }}" akan dihapus permanen.'
                                    data-modal-confirm="Ya, hapus permanen"
                                    data-modal-action="{{ route('superadmin.struktur.force-delete', $item->id) }}"
                                    data-modal-method="DELETE">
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

    <div style="margin-top: 20px;">
        @include('superadmin.konten.profil.struktur.partials.paginate', ['items' => $items])
    </div>
@endif
