{{--
    Page header for inner pages on the dark "space" theme: HUD-style mono
    label, oversized display title, slow orbit rings on the right, a giant cropped outline word and a
    diagonal light trail (CSS only, deliberately no grid —
    the WebGL planet is reserved for the homepage hero). Leaves room at the
    top for the fixed transparent space header.
--}}
@props([
    'eyebrow' => '',
    'code' => null,
    'title',
    'subtitle' => '',
    'breadcrumbItems' => null,
    'art' => null, // file name in public/images/space (nebula-carina, earth-iss, pillars), wide screens only
])

<section class="relative overflow-hidden pt-32 pb-10 md:pt-36 md:pb-14 border-b border-white/10">
    <!-- Art composition (no grid): giant cropped outline word, a diagonal
         light-trail hairline, off-canvas orbit arcs and a star-chart label. -->
    <span class="space-page-header__word" aria-hidden="true">{{ $eyebrow }}</span>
    <span class="space-page-header__trail" aria-hidden="true"></span>
    <span class="hidden md:block absolute right-[6%] top-[22%] font-mono text-[9px] uppercase tracking-[0.3em] text-white/30 pointer-events-none" aria-hidden="true">RA 14h 29m &middot; DEC &minus;62&deg;</span>
    <div class="space-page-header__orbits pointer-events-none" aria-hidden="true">
        @for ($n = 1; $n <= 5; $n++)
            <span class="orbit" style="--i: {{ $n }}"></span>
        @endfor
    </div>
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true" style="background: radial-gradient(circle at 85% 50%, rgb(var(--lime-400) / 0.10), transparent 45%), radial-gradient(ellipse 50% 60% at 60% 0%, rgb(124 92 255 / 0.10), transparent 70%);"></div>

    @if ($art)
        {{-- Dark: faded NASA photo behind. Both themes: a small 3D scene (planet or sky objects). --}}
        <img src="/images/space/{{ $art }}.webp" alt="" aria-hidden="true" width="800" height="500" loading="lazy" class="page-photo page-photo--dark-only hidden lg:block absolute right-0 top-0 h-full w-[46%] object-cover opacity-70 pointer-events-none">
        <div class="hidden lg:block absolute right-[4%] top-1/2 -translate-y-1/2 w-[400px] xl:w-[460px] h-[85%] max-h-[360px] pointer-events-none" aria-hidden="true">
            <canvas data-scene class="scene-canvas w-full h-full"></canvas>
        </div>
    @endif

    <div class="relative max-w-[1440px] mx-auto px-4 md:px-8">
        @if ($breadcrumbItems)
            <x-public.breadcrumbs :items="$breadcrumbItems" variant="space" />
        @endif
        <p data-reveal-load class="flex items-center gap-3 font-mono text-[10px] md:text-[11px] uppercase tracking-[0.25em] text-white/55 mb-6">
            <span class="text-brand-400">[ {{ $code ?? '00' }} ]</span>
            <span class="h-px w-10 bg-white/25"></span>
            {{ $eyebrow }}
        </p>
        <x-public.headline
            as="h1"
            reveal="load"
            :text="$title"
            class="font-display font-semibold text-[2rem] sm:text-5xl lg:text-6xl xl:text-7xl leading-[1.04] tracking-tight text-white max-w-5xl mb-6 [text-wrap:balance]"
        />
        @if ($subtitle)
            <p data-reveal-load style="--d: 160ms" class="text-base md:text-lg text-white/60 leading-relaxed max-w-2xl">{{ $subtitle }}</p>
        @endif
        @if (trim($slot))
            <div data-reveal-load style="--d: 240ms" class="mt-8">{{ $slot }}</div>
        @endif
    </div>
</section>
