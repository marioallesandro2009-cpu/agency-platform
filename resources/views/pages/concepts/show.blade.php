@php
    $consultUrl = '/konsultasi?service=' . rawurlencode('Software Custom');
    $pageUrl = route('software-examples.show', $example);
    $breadcrumbItems = [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Software Custom', 'href' => '/jasa-software-custom'],
        ['label' => 'Contoh Sistem', 'href' => '/contoh-sistem'],
        ['label' => $example->title],
    ];

    // No rating or review blocks: there is nothing real to report.
    $serviceJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $example->title,
        'serviceType' => 'Custom software development',
        'description' => $example->seo_description,
        'url' => $pageUrl,
        'areaServed' => 'ID',
        'provider' => \App\Support\BrandEntity::reference($settings),
    ];
    $faqJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($example->faqs)->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
        ])->values()->all(),
    ];
@endphp

<x-layouts.public
    theme="space"
    accent="blue"
    :seo-title="$example->seo_title"
    :seo-description="$example->seo_description"
    :seo-json-ld="[$serviceJsonLd, $faqJsonLd]"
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
            <p class="inline-block rounded-full border border-brand-400 bg-brand-400/15 px-4 py-1.5 text-sm font-semibold text-white mb-5">Contoh konsep, bukan proyek klien</p>
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-brand-300 mb-3">{{ $example->category }}</p>
            <h1 class="font-display font-bold text-[2.15rem] sm:text-5xl leading-[1.08] text-white mb-5 max-w-4xl [text-wrap:balance]">{{ $example->title }}</h1>
            <p class="text-lg text-white/75 leading-relaxed max-w-2xl mb-8">{{ $example->about }}</p>
            <a href="{{ $consultUrl }}" class="btn-space btn-space--lg btn-space--pill">Konsultasi <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    @if ($example->mockup)
        <section id="tampilan" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 pt-12 md:pt-16">
            <x-public.corp-heading label="Rancangan Tampilan" title="Seperti Apa Layarnya" />
            <p class="-mt-4 mb-6 text-white/65 max-w-3xl">Rancangan awal untuk bahan diskusi, dengan nama dan angka rekaan. Ini bukan aplikasi yang sudah jadi.</p>
            @include('partials.public.mockups.icons')
            <div class="space-y-8">
                @include('partials.public.mockups.' . $example->mockup)
            </div>
        </section>
    @endif

    <section class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-start">
            <div>
                <x-public.corp-heading label="Masalah" title="Masalah yang Diselesaikan" class="!mb-4" />
                <p class="text-white/80 md:text-lg leading-relaxed">{{ $example->problem }}</p>
            </div>
            <div>
                <x-public.corp-heading label="Alur" title="Cara Kerja dalam 3 Langkah" class="!mb-4" />
                <ol class="border-t border-white/15">
                    @foreach ($example->steps as $i => $step)
                        <li class="flex gap-4 py-4 border-b border-white/10">
                            <span class="font-mono text-sm text-brand-300 pt-1">{{ $i + 1 }}</span>
                            <div>
                                <h3 class="font-display font-bold text-lg text-white">{{ $step['title'] }}</h3>
                                <p class="text-white/70 leading-relaxed">{{ $step['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="border-y border-white/10 bg-space-deep/60 py-12 md:py-16">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.corp-heading label="Fitur" title="Fitur Utama, Dijelaskan Satu per Satu" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($example->features as $feature)
                    <article class="rounded-sm border border-white/15 bg-space-void p-5 md:p-6">
                        <h3 class="font-display font-bold text-xl leading-snug text-white mb-3">{{ $feature['title'] }}</h3>
                        <p class="text-white/70 leading-relaxed">{{ $feature['text'] }}</p>
                    </article>
                @endforeach
            </div>
            <p class="mt-6 text-sm text-white/55 max-w-3xl">Daftar fitur adalah usulan awal. Isinya disesuaikan setelah proses kerja Anda dipetakan.</p>
        </div>
    </section>

    <section class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        @if ($costs)
            <div id="biaya-lain" class="scroll-mt-24 mb-12 rounded-sm border border-white/15 bg-space-deep p-5 md:p-7">
                <h2 class="font-display font-bold text-2xl text-white mb-2">Biaya Lain yang Mungkin Berlaku</h2>
                <p class="text-white/70 leading-relaxed max-w-3xl mb-5">Di luar biaya pembuatan, biaya berikut mungkin ada, tergantung rancangan sistem. Mana yang berlaku dijelaskan sejak awal, sebelum Anda memutuskan.</p>
                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($costs as $cost)
                        <div class="border-t border-white/15 pt-3">
                            <dt class="font-semibold text-white mb-1">{{ $cost['title'] }}</dt>
                            <dd class="text-sm text-white/65 leading-relaxed">{{ $cost['text'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif

        <x-public.corp-heading label="Untuk Siapa" title="Cocok untuk Siapa" class="!mb-4" />
        <p class="text-white/80 md:text-lg leading-relaxed max-w-3xl mb-12">{{ $example->suitable_for }}</p>

        <x-public.corp-heading label="FAQ" title="Pertanyaan Umum" class="!mb-4" />
        <div class="max-w-3xl border-t border-white/15">
            @foreach ($example->faqs as $faq)
                <details class="group border-b border-white/15">
                    <summary class="flex items-start justify-between gap-6 py-5 cursor-pointer list-none font-display font-bold text-lg text-white [&::-webkit-details-marker]:hidden">
                        {{ $faq['question'] }}
                        <span class="text-brand-300 text-xl leading-none transition-transform duration-200 group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="pb-6 text-white/65 leading-relaxed">{{ $faq['answer'] }}</p>
                </details>
            @endforeach
        </div>
    </section>

    <section class="max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
        <x-public.corp-heading label="Lainnya" title="Contoh Sistem Lain" />
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($others as $other)
                @include('pages.concepts.card', ['example' => $other, 'isTop' => false])
            @endforeach
        </div>
        <p class="mt-6 text-white/65">Kembali ke <a href="{{ url('/jasa-software-custom') }}" class="text-brand-300 underline underline-offset-4 hover:text-brand-200">jasa pembuatan software custom</a>.</p>
    </section>

    <x-public.offer-band />

    <x-public.contact-cta
        form-id="concept-cta-form"
        eyebrow="Konsultasi"
        title="Kami Dapat Membangun Sesuai Cara Kerja Anda"
        description="Diskusi awal gratis dan tanpa kewajiban. Ceritakan proses yang berjalan sekarang."
        source="konsultasi"
        service-interested="Software Custom"
    />
</x-layouts.public>
