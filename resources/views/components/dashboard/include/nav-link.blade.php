@props(['item'])

@php
    $isActive = (bool) ($item->active ?? false);
@endphp

<a href="{{ $item->href ?? '#' }}" class="ni {{ $isActive ? 'on' : '' }}"
    @if ($isActive) aria-current="page" @endif>
    <span>{{ $item->judhul }}</span>
</a>
