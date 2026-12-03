<div class="tw">
    <table>
        <thead>
            <tr>
                <th style="width: 48px;">#</th>
                <th>Pertanyaan</th>
                <th>Jawaban</th>
                <th style="width: 140px;">Dihapus Pada</th>
                <th style="width: 112px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td style="color: var(--mut);">
                        {{ $items->firstItem() + $loop->index }}
                    </td>
                    <td style="white-space: normal; max-width: 280px; font-weight: 600;">
                        {{ $item->pitakon }}
                    </td>
                    <td style="white-space: normal; max-width: 340px; color: var(--mut);">
                        {{ \Illuminate\Support\Str::limit(strip_tags($item->wangsulan), 90) }}
                    </td>
                    <td style="font-size: 0.8rem; color: var(--mut);">
                        {{ optional($item->deleted_at)->format('d M Y H:i') ?? '—' }}
                    </td>
                    <td>
                        <div class="row-actions" role="group" aria-label="Aksi Sampah FAQ">
                            @if (Route::has('superadmin.faq.restore'))
                                <form method="POST" action="{{ route('superadmin.faq.restore', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="ia ia-ok" title="Pulihkan FAQ"
                                        aria-label="Pulihkan FAQ">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 12a9 9 0 1 0 3-6.7" />
                                            <path d="M3 4v5h5" />
                                        </svg>
                                    </button>
                                </form>
                            @endif

                            @if (Route::has('superadmin.faq.force-delete'))
                                <form method="POST" action="{{ route('superadmin.faq.force-delete', $item->id) }}"
                                    data-faq-confirm-form data-confirm-title="Hapus Permanen?"
                                    data-confirm-message="Pertanyaan &ldquo;{{ \Illuminate\Support\Str::limit($item->pitakon, 70) }}&rdquo; akan dihapus permanen dan tidak bisa dikembalikan."
                                    data-confirm-btn="Hapus Permanen">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ia ia-danger" title="Hapus Permanen"
                                        aria-label="Hapus Permanen FAQ">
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
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
