@if (session('success'))
    <div class="al pop-al" role="status">
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="al pop-al is-err" role="alert">
        <span>{{ session('error') }}</span>
    </div>
@endif
