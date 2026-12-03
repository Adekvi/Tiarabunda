@php
    $filterAction =
        $isTrash && Route::has('superadmin.faq.trash') ? route('superadmin.faq.trash') : route('superadmin.faq.index');
@endphp

<form method="GET" action="{{ $filterAction }}" class="faq-filter {{ $isTrash ? 'is-trash' : '' }}">
    <div class="f" style="margin-bottom: 0;">
        <label for="q">Cari</label>
        <div class="field-icon">
            <svg class="field-icon__svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-3.5-3.5" />
            </svg>
            <input id="q" type="search" name="q" value="{{ request('q') }}"
                placeholder="Cari pertanyaan atau jawaban…" autocomplete="off">
        </div>
    </div>

    @if (!$isTrash)
        <div class="f" style="margin-bottom: 0;">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </div>
    @endif

    <div class="faq-filter__actions">
        <button type="submit" class="btn" title="Terapkan filter">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z" />
            </svg>
            <span>Terapkan</span>
        </button>

        @if (request()->hasAny(['q', 'status']))
            <a href="{{ $filterAction }}" class="btn gh" title="Reset filter">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7" />
                    <path d="M3 4v5h5" />
                </svg>
                <span>Reset</span>
            </a>
        @endif
    </div>
</form>
