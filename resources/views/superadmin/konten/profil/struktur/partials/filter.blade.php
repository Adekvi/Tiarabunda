<form method="GET" action="{{ route('superadmin.struktur.index') }}" class="card str-filter" role="search">
    <div class="f str-filter__search">
        <label for="q">Cari Jabatan / Pejabat</label>
        <div class="field-icon">
            <svg class="field-icon__svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-3.5-3.5" />
            </svg>
            <input id="q" type="search" name="q" value="{{ request('q') }}"
                placeholder="Cari jabatan, pejabat, atau kunci..." autocomplete="off">
        </div>
    </div>

    <div class="f str-filter__parent">
        <label for="parent">Tingkat / Induk</label>
        <select id="parent" name="parent">
            <option value="">Semua Tingkat</option>
            <option value="root" @selected(request('parent') === 'root')>Pimpinan Puncak (Tanpa Induk)</option>
            @foreach ($parentOptions ?? [] as $opt)
                @if (is_object($opt) || is_array($opt))
                    @php
                        $optId = data_get($opt, 'id');
                        $optJudhul = data_get($opt, 'judhul');
                    @endphp
                    <option value="{{ $optId }}" @selected((string) request('parent') === (string) $optId)>
                        Bawahan: {{ $optJudhul }}
                    </option>
                @endif
            @endforeach
        </select>
    </div>

    <div class="f str-filter__status">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Semua Status</option>
            <option value="active" @selected(request('status') === 'active')>Aktif</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
        </select>
    </div>

    <div class="str-filter__actions">
        <button type="submit" class="btn str-filter__btn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
            </svg>
            Terapkan
        </button>
        @if (request()->hasAny(['q', 'status', 'parent']))
            <a href="{{ route('superadmin.struktur.index') }}" class="btn gh str-filter__btn">Reset</a>
        @endif
    </div>
</form>
