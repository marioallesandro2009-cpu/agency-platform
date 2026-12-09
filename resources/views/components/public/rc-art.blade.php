@props(['type' => 'scatter'])
{{-- Small animated artwork for the tall bento cards (circles, triangles, sheets). Decorative only. --}}
<span {{ $attributes->merge(['class' => 'rc-art']) }} aria-hidden="true">
    @if ($type === 'orbit')
        <svg viewBox="0 0 240 150" class="rc-art__svg" fill="none" stroke="currentColor" stroke-width="1">
            <circle cx="120" cy="75" r="22" class="rc-art__fill" stroke="none"/>
            <circle cx="120" cy="75" r="42" stroke-opacity=".35" stroke-dasharray="3 4"/>
            <circle cx="120" cy="75" r="62" stroke-opacity=".25"/>
            <circle cx="120" cy="75" r="82" stroke-opacity=".15" stroke-dasharray="2 6"/>
            <g class="rc-spin" style="--t: 14s"><circle cx="162" cy="75" r="5" class="rc-art__fill" stroke="none"/><path d="M120 13l6 10h-12z" class="rc-art__fill" stroke="none"/></g>
            <g class="rc-spin rc-spin--rev" style="--t: 22s"><circle cx="38" cy="75" r="4" class="rc-art__fill" stroke="none"/><circle cx="120" cy="137" r="6" stroke-opacity=".6"/></g>
        </svg>
    @elseif ($type === 'bars')
        <svg viewBox="0 0 240 150" class="rc-art__svg" fill="none" stroke="currentColor" stroke-width="1">
            <path d="M20 128h200" stroke-opacity=".3"/>
            @foreach ([[34, 58], [66, 88], [98, 46], [130, 104], [162, 72], [194, 94]] as $i => [$x, $h])
                <rect x="{{ $x }}" y="{{ 128 - $h }}" width="20" height="{{ $h }}" rx="5" class="rc-art__fill rc-bar" style="--i: {{ $i }}; opacity: {{ $i === 3 ? 1 : .45 }}" stroke="none"/>
            @endforeach
            <path d="M24 88 L76 62 L108 78 L140 34 L172 52 L214 22" stroke-opacity=".7" stroke-dasharray="4 4" class="rc-dash"/>
            <path d="M214 12l6 10h-12z" class="rc-art__fill" stroke="none"/>
        </svg>
    @else
        <svg viewBox="0 0 240 150" class="rc-art__svg" fill="none" stroke="currentColor" stroke-width="1">
            <g class="rc-float" style="--i: 0"><rect x="22" y="30" width="74" height="54" rx="8" stroke-opacity=".5" transform="rotate(-8 59 57)"/><path d="M30 46h58M30 58h58M30 70h40" stroke-opacity=".3" transform="rotate(-8 59 57)"/></g>
            <g class="rc-float" style="--i: 1"><rect x="132" y="22" width="80" height="58" rx="8" stroke-opacity=".5" transform="rotate(7 172 51)"/><path d="M140 40h64M140 52h64M140 64h44" stroke-opacity=".3" transform="rotate(7 172 51)"/></g>
            <g class="rc-float" style="--i: 2"><path d="M70 100h56a10 10 0 0110 10v8a10 10 0 01-10 10H96l-12 10v-10H70a10 10 0 01-10-10v-8a10 10 0 0110-10z" class="rc-art__fill" fill-opacity=".18" stroke-opacity=".7"/></g>
            <path d="M96 62C112 70 122 66 134 56M150 82C146 96 140 104 132 110" stroke-opacity=".45" stroke-dasharray="3 5" class="rc-dash"/>
            <g class="rc-float" style="--i: 3"><path d="M180 104l12 20h-24z" class="rc-art__fill" stroke="none"/><circle cx="212" cy="112" r="6" stroke-opacity=".6"/><circle cx="20" cy="112" r="4" class="rc-art__fill" stroke="none"/></g>
        </svg>
    @endif
</span>
