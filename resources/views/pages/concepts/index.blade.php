@php
    // Categories appear in the order of their first example.
    $groups = $examples->groupBy('category');
    $breadcrumbItems = [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Software Custom', 'href' => '/jasa-software-custom'],
        ['label' => 'Contoh Sistem'],
    ];
@endphp

<x-layouts.public
    theme="space"
    :seo-title="$page->content['seo_title'] ?? $page->title"
    :seo-description="$page->content['seo_description'] ?? $page->subtitle"
>
    @push('head')
        @include('partials.public.mockups.head')
    @endpush

    @if ($isDraft)
        @push('head')
            <meta name="robots" content="noindex, nofollow">
        @endpush
    @endif

    <section class="corp-hero relative overflow-hidden pt-24 md:pt-28 pb-10 md:pb-14 border-b border-white/10">
        <div class="relative max-w-[1320px] mx-auto px-4 md:px-8">
            @if ($isDraft)
                <p class="mb-5 rounded-sm border border-brand-400 bg-brand-400/15 px-4 py-3 text-sm font-semibold text-white" role="status">Pratinjau draf. Halaman ini belum terbit dan hanya terlihat oleh admin.</p>
            @endif
            <x-public.breadcrumbs :items="$breadcrumbItems" variant="space" />
            <h1 class="font-display font-bold text-[2.15rem] sm:text-5xl leading-[1.08] text-white mb-5 max-w-4xl [text-wrap:balance]">{{ $page->title }}</h1>
            <p class="text-lg text-white/70 leading-relaxed max-w-2xl">{{ $page->subtitle }}</p>
        </div>
    </section>

    <section class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <nav aria-label="Kategori contoh" class="mb-10">
            <ul class="flex flex-wrap gap-2">
                @foreach ($groups as $category => $items)
                    <li><a href="#{{ \Illuminate\Support\Str::slug($category) }}" class="block rounded-full border border-white/20 px-4 py-2 text-sm text-white/80 hover:border-brand-400 hover:text-white">{{ $category }} ({{ $items->count() }})</a></li>
                @endforeach
            </ul>
        </nav>

        @include('partials.public.mockups.icons')
        @foreach ($groups as $category => $items)
            <div id="{{ \Illuminate\Support\Str::slug($category) }}" class="scroll-mt-24 mb-14 last:mb-0">
                <h2 class="font-display font-bold text-2xl text-white border-t-2 border-brand-400 pt-4 mb-5">{{ $category }}</h2>
                @php $spans = ['md:col-span-7 bento-leaf', 'md:col-span-5 bento-leaf-r', 'md:col-span-5 bento-leaf-r', 'md:col-span-7 bento-leaf']; @endphp
                <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5">
                    @foreach ($items as $example)
                        @include('pages.concepts.card', ['isTop' => $example->is($examples->first()), 'span' => $spans[$loop->index % 4]])
                    @endforeach
                </div>
            </div>
        @endforeach
        <p class="mt-8 text-white/65 max-w-3xl">Semua halaman di atas adalah contoh konsep, bukan proyek klien. Baca juga <a href="{{ url('/jasa-software-custom') }}" class="text-brand-300 underline underline-offset-4 hover:text-brand-200">jasa pembuatan software custom</a>.</p>
    </section>

    <x-public.offer-band />

    <x-public.contact-cta
        eyebrow="Mulai dari Diskusi"
        title="Ceritakan Proses yang Ingin Dirapikan"
        description="Diskusi awal gratis dan tanpa kewajiban. Kebutuhan Anda tidak harus ada di daftar ini."
        service-interested="Software Custom"
    />
</x-layouts.public>
