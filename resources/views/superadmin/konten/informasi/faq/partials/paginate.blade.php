@if ($items->hasPages())
    @php
        $paginator =
            $isTrash && \Illuminate\Support\Facades\Route::has('superadmin.faq.trash')
                ? $items->withPath(route('superadmin.faq.trash'))
                : $items;
    @endphp

    <div class="faq-pager">
        <p>
            Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }}
            dari {{ $items->total() }} data
        </p>
        <div>
            {{ $paginator->links('superadmin.konten.informasi.faq.pagination.faq') }}
        </div>
    </div>
@endif
