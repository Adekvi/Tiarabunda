@if ($items->hasPages())
    <div class="str-pager">
        <p>
            Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }}
            dari {{ $items->total() }} unit
        </p>
        <div class="str-pager__nav">
            {{ $items->withQueryString()->links() }}
        </div>
    </div>
@endif
