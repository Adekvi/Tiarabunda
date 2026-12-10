@props(['item'])

@php
    $isOpen = (bool) ($item->active ?? false);
@endphp

<div class="grp {{ $isOpen ? 'open' : '' }}" data-nav-group>
    <button type="button" class="ni" data-nav-toggle aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
        <x-dashboard.include.nav-icon :name="$item->ikon ?? 'dot'" />
        <span>{{ $item->judhul }}</span>
        <svg class="ch" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 12 15 18 9" />
        </svg>
    </button>

    <div class="sub">
        <div>
            @foreach ($item->children ?? [] as $child)
                <x-dashboard.include.nav-link :item="$child" />
            @endforeach
        </div>
    </div>
</div>
