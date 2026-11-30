@if ($popups->hasPages())
    <div class="pop-pager">
        <p>Menampilkan {{ $popups->firstItem() }}–{{ $popups->lastItem() }} dari {{ $popups->total() }}</p>
        <div>{{ $popups->links('superadmin.konten.landing.popup.pagination.pop') }}</div>
    </div>
@endif
