@props(['data' => []])

@php
    $visi = collect(data_get($data, 'visi', []))->first();
    $misi = collect(data_get($data, 'misi', []))->first();
    $lain = collect(data_get($data, 'lain', []));
@endphp

<section class="vm" id="visi-misi">
    <div class="wrap vm__wrap">

        @if ($visi)
            <article class="vm__visi rv" data-vm-spotlight>
                <div class="vm__visi-glow" aria-hidden="true"></div>
                <div class="vm__visi-inner">
                    <div class="vm__visi-top">
                        <span class="vm__eyebrow vm__eyebrow--light">
                            {{ data_get($visi, 'judhul') ?: 'Visi Institusi' }}
                        </span>
                        @if (data_get($visi, 'isi'))
                            <button type="button" class="vm__copy-btn" data-copy-visi="{{ e(data_get($visi, 'isi')) }}"
                                title="Salin teks visi">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2">
                                    </rect>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                </svg>
                                <span>Salin Visi</span>
                            </button>
                        @endif
                    </div>

                    @if (data_get($visi, 'isi'))
                        <blockquote class="vm__quote">
                            <p>{{ data_get($visi, 'isi') }}</p>
                        </blockquote>
                    @endif
                </div>
            </article>
        @endif

        @if ($misi)
            @php
                $list = data_get($misi, 'dhaptar', []);
                if (is_string($list)) {
                    $list = json_decode($list, true) ?: [];
                }
                if (!is_array($list)) {
                    $list = [];
                }
            @endphp
            <article class="vm__misi rv">
                <div class="vm__misi-grid">
                    <div class="vm__head vm__head--sticky">
                        <span class="vm__eyebrow">
                            {{ data_get($misi, 'judhul') ?: 'Misi Strategis' }}
                        </span>
                        <h2 class="vm__title">Langkah Nyata Mewujudkan Visi</h2>
                        @if (data_get($misi, 'isi'))
                            <p class="vm__lead">{{ data_get($misi, 'isi') }}</p>
                        @else
                            <p class="vm__lead">Komitmen berkelanjutan dalam penyelenggaraan Tridharma Perguruan Tinggi
                                yang unggul dan berdampak.</p>
                        @endif
                    </div>

                    @if (count($list) > 0)
                        <ol class="vm__points">
                            @foreach ($list as $i => $text)
                                <li class="vm__point" style="--i: {{ $i }}">
                                    <span class="vm__point-num" aria-hidden="true">
                                        {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div class="vm__point-body">
                                        <p class="vm__point-text">{{ $text }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </article>
        @endif

        @foreach ($lain as $row)
            @php
                $list = data_get($row, 'dhaptar', []);
                if (is_string($list)) {
                    $list = json_decode($list, true) ?: [];
                }
                if (!is_array($list)) {
                    $list = [];
                }
            @endphp
            <article class="vm__extra rv">
                <div class="vm__misi-grid">
                    <div class="vm__head vm__head--sticky">
                        <span class="vm__eyebrow">
                            Komitmen &amp; Arah
                        </span>
                        @if (data_get($row, 'judhul'))
                            <h2 class="vm__title">{{ data_get($row, 'judhul') }}</h2>
                        @endif
                        @if (data_get($row, 'isi'))
                            <p class="vm__lead">{{ data_get($row, 'isi') }}</p>
                        @endif
                    </div>

                    @if (count($list) > 0)
                        <ul class="vm__points vm__points--bullet">
                            @foreach ($list as $i => $text)
                                <li class="vm__point" style="--i: {{ $i }}">
                                    <span class="vm__point-dot" aria-hidden="true"></span>
                                    <div class="vm__point-body">
                                        <p class="vm__point-text">{{ $text }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </article>
        @endforeach

    </div>
</section>
