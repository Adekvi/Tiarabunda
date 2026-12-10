@props(['item'])

@php
    $isActive = (bool) ($item->active ?? false);
@endphp

<a href="{{ $item->href ?? '#' }}" class="ni {{ $isActive ? 'on' : '' }}"
    @if ($isActive) aria-current="page" @endif>
    <x-dashboard.include.nav-icon :name="$item->ikon ?? 'dot'" />
    <span>{{ $item->judhul }}</span>
</a>
