{{-- Right after the hero: the pain, the low-risk first step, then real screens. --}}
<x-public.offer-band pains="bisnis" />

@if ($concepts->isNotEmpty())
    @push('head')
        @include('partials.public.mockups.head')
    @endpush
    @include('partials.public.mockups.icons')

    <section class="max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
        <h2 data-reveal class="font-display font-bold text-2xl md:text-3xl text-white mb-2 [text-wrap:balance]">Seperti Ini Layar yang Bisa Kami Bangun</h2>
        <p class="text-white/70 mb-6">Contoh konsep dengan data ilustrasi, bukan proyek klien.</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($concepts as $example)
                @include('pages.concepts.card', ['isTop' => false])
            @endforeach
        </div>
        <p class="mt-6">
            <a href="{{ route('software-examples') }}" class="btn-space btn-space--lg btn-space--glass">Lihat Semua Contoh <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </p>
    </section>
@endif
