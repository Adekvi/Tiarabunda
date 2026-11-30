<form method="GET" action="{{ route('superadmin.popup.index') }}" class="card pop-filter">
    @if ($isTrashed)
        <input type="hidden" name="view" value="trashed">
    @endif

    <div class="pop-filter__field">
        <label for="pop-kat">Kategori</label>
        <select id="pop-kat" name="kategori" class="pop-input">
            <option value="">-- Semua Kategori --</option>
            @foreach ($kategoris as $key => $label)
                <option value="{{ $key }}" @selected($kategori === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="pop-filter__field pop-filter__field--grow">
        <label for="pop-q">Pencarian</label>
        <input id="pop-q" type="text" name="q" value="{{ $search }}" class="pop-input"
            placeholder="Cari judul, badge, atau deskripsi...">
    </div>

    <div class="pop-filter__actions">
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('superadmin.popup.index', $isTrashed ? ['view' => 'trashed'] : []) }}"
            class="btn pop-btn-ghost">Reset</a>
    </div>
</form>
