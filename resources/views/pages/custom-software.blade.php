@php
    // Headings are numbered in order, with or without the concept section.
    $sections = array_merge(['solusi'], $concepts->isNotEmpty() ? ['contoh'] : [], ['proses', 'harga', 'faq']);
    $no = [];
    foreach ($sections as $position => $section) {
        $no[$section] = str_pad($position + 1, 2, '0', STR_PAD_LEFT);
    }
    $no += ['contoh' => null];
    $breadcrumbItems = [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Jasa & Layanan', 'href' => '/jasa-website'],
        ['label' => $service->name],
    ];
    $consultUrl = \App\Support\WhatsApp::url(\App\Support\WhatsApp::SOFTWARE);
    $aiUrl = \App\Support\WhatsApp::url(\App\Support\WhatsApp::AI);

    $pains = [
        ['icon' => 'M4 6h16M4 12h10M4 18h6', 'title' => 'Data di mana-mana', 'text' => 'Pesanan dan stok tercatat di spreadsheet dan chat. Angkanya beda.'],
        ['icon' => 'M12 4v8l5 3M12 21a9 9 0 100-18 9 9 0 000 18z', 'title' => 'Kerjaan manual berulang', 'text' => 'Rekap laporan tiap minggu masih dikerjakan manual.'],
        ['icon' => 'M3 12h4l3-8 4 16 3-8h4', 'title' => 'Sulit dipantau', 'text' => 'Mau tahu progres, harus tanya satu per satu.'],
        ['icon' => 'M4 4h7v7H4zM13 13h7v7h-7zM13 4h7v4h-7zM4 15h7v5H4z', 'title' => 'Aplikasi siap pakai kurang pas', 'text' => 'Fiturnya banyak yang tidak dipakai, yang dibutuhkan tidak ada.'],
    ];

    $solutions = [
        ['icon' => 'M4 5h16v14H4zM4 9h16M8 13h4', 'name' => 'Aplikasi', 'text' => 'Untuk alur kerja yang tidak dicakup aplikasi siap pakai.'],
        ['icon' => 'M12 3c4.4 0 8 1.3 8 3s-3.6 3-8 3-8-1.3-8-3 3.6-3 8-3zM4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6', 'name' => 'Data dan Laporan', 'text' => 'Data di satu tempat, laporan tersusun sendiri.'],
        ['icon' => 'M13 3L5 14h6l-1 7 8-11h-6z', 'name' => 'Otomasi', 'text' => 'Tugas berulang jalan sendiri.'],
        ['icon' => 'M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8zM19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z', 'name' => 'Fitur AI', 'text' => 'Chatbot, baca dokumen, dan lainnya, kalau cocok.'],
    ];

    $aiExplore = [
        'Chatbot untuk pertanyaan pelanggan',
        'Baca dan ambil data dari dokumen',
        'Bantu analisis informasi',
        'Tambah AI ke aplikasi yang sudah ada',
    ];

    $process = [
        ['title' => 'Ngobrol', 'output' => 'Ceritakan proses dan kendala Anda.'],
        ['title' => 'Rencana', 'output' => 'Kami petakan fitur dan caranya.'],
        ['title' => 'Pengerjaan', 'output' => 'Dibuat sesuai ruang lingkup yang disepakati.'],
        ['title' => 'Serah Terima', 'output' => 'Selesai dan siap dipakai.'],
    ];

    $faqs = [
        ['question' => 'Apa itu software custom?', 'answer' => 'Aplikasi yang dibuat sesuai cara kerja Anda, bukan memakai fitur standar aplikasi siap pakai.'],
        ['question' => 'Bisa pakai AI?', 'answer' => 'Bisa, kalau cocok. Dicek dulu per proyek.'],
        ['question' => 'Bisa mengembangkan sistem yang sudah ada?', 'answer' => 'Bisa dibahas dulu. Kami evaluasi sebelum memutuskan.'],
        ['question' => 'Berapa biayanya?', 'answer' => 'Tergantung fitur, integrasi, dan ruang lingkup. DP 50% di awal, sisanya setelah selesai dan siap dipakai.'],
    ];

    $serviceJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Jasa Pembuatan Software Custom',
        'serviceType' => 'Custom software development',
        'description' => $service->seo_description ?: $service->short_description,
        'url' => url('/jasa-software-custom'),
        'areaServed' => 'ID',
        'provider' => \App\Support\BrandEntity::reference($settings),
    ];

    $faqJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqs)->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
        ])->values()->all(),
    ];
@endphp

<x-layouts.public
    theme="space"
    :seo-title="$service->seo_title ?: $service->name"
    :seo-description="$service->seo_description ?: $service->short_description"
    :seo-image="$service->image"
    :seo-json-ld="[$serviceJsonLd, $faqJsonLd]"
>
    {{-- Hero: short claim on the left, the orbit picture on the right --}}
    <section class="relative overflow-hidden pt-24 md:pt-28 pb-12 md:pb-16 border-b border-white/10">
        <div class="relative max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.breadcrumbs :items="$breadcrumbItems" variant="space" />
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7">
                    <p data-reveal-load class="font-mono text-[11px] uppercase tracking-[0.14em] text-brand-300 mb-6">Software Custom</p>
                    <h1 data-reveal-load class="font-display font-bold text-[2.15rem] sm:text-5xl xl:text-[3.75rem] leading-[1.08] text-white mb-6 [text-wrap:balance]">Rapikan Pekerjaan Bisnis dalam Satu Sistem yang Dibuat untuk Anda.</h1>
                    <p data-reveal-load style="--d: 120ms" class="text-lg text-white/70 leading-relaxed max-w-xl mb-9">Kami buatkan sistem yang mengikuti cara kerja Anda.</p>
                    <div data-reveal-load style="--d: 200ms" class="flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill">Diskusikan Kebutuhan Sistem <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
                        <a href="{{ $concepts->isNotEmpty() ? '#contoh-sistem' : '#solusi' }}" class="btn-space btn-space--lg btn-space--glass">Lihat Contoh Sistem <span class="btn-space__arrow" aria-hidden="true">&darr;</span></a>
                    </div>
                </div>
                <div data-reveal-load style="--d: 160ms" class="lg:col-span-5 max-w-md mx-auto w-full">
                    <div class="relative aspect-[5/4] w-full min-h-[320px] lg:aspect-square lg:w-[125%] lg:-ml-[12%] lg:-my-6" role="img" aria-label="Objek 3D: planet dan satelit di tema gelap, matahari dan balon udara di tema terang">
                    <canvas data-scene class="scene-canvas w-full h-full"></canvas>
                </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Problem --}}
    <section class="max-w-[1320px] mx-auto px-4 md:px-8 pt-12 md:pt-16">
        <x-public.corp-heading label="Masalah" title="Kerja Mulai Terasa Ribet?" />
        @php $painSpan = ['md:col-span-5 md:row-span-2 bento-arch', 'md:col-span-4 bento-leaf', 'md:col-span-3 bento-pill', 'md:col-span-7 bento-leaf-r']; @endphp
        <ul class="grid grid-cols-1 md:grid-cols-12 gap-2.5 bento-grid">
            @foreach ($pains as $pain)
                <li data-reveal class="bento-card {{ $painSpan[$loop->index % 4] }} {{ $loop->first ? 'bento-card--accent' : '' }} p-6 md:p-8">
                    <span class="rc-head"><svg class="rc-tile" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $pain['icon'] }}"/></svg><span class="rc-chip"><i></i>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></span>
                    @if ($loop->index % 4 === 0)<x-public.rc-art type="scatter" />@endif
                    <p class="font-display font-bold text-lg leading-snug text-white mb-2">{{ $pain['title'] }}</p>
                    <p class="text-sm text-white/65 leading-relaxed">{{ $pain['text'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- What we build, with AI as one of the options --}}
    <section id="solusi" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <x-public.corp-heading :index="$no['solusi']" label="Solusi" title="Yang Bisa Kami Buat" />
        @php $solSpan = ['md:col-span-7 bento-leaf', 'md:col-span-5 md:row-span-2 bento-arch', 'md:col-span-4 bento-pill', 'md:col-span-3 bento-leaf-r']; @endphp
        <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5">
            @foreach ($solutions as $group)
                <article data-reveal class="bento-card {{ $solSpan[$loop->index % 4] }} p-6 md:p-8">
                    <span class="rc-head"><svg class="rc-tile" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $group['icon'] }}"/></svg><span class="rc-chip"><i></i>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></span>
                    @if ($loop->index % 4 === 1)<x-public.rc-art type="orbit" />@endif
                    <h3 class="font-display font-bold text-xl leading-snug text-white mb-2">{{ $group['name'] }}</h3>
                    <p class="text-sm text-white/75 leading-relaxed">{{ $group['text'] }}</p>
                </article>
            @endforeach
        </div>

        <div id="solusi-ai" data-reveal class="scroll-mt-24 mt-6 rounded-sm border border-brand-400/40 bg-brand-400/10 p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-6 md:gap-10">
            <div class="flex-1">
                <h3 class="font-display font-bold text-xl md:text-2xl text-white mb-1">Soal AI</h3>
                <p class="text-white/65 mb-4">Tidak semua bisnis butuh AI. Dicek dulu per proyek.</p>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2 text-white/80">
                    @foreach ($aiExplore as $item)
                        <li class="flex items-start gap-3"><span class="w-3 h-px bg-brand-400 shrink-0 mt-[0.8rem]" aria-hidden="true"></span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ $aiUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--pill shrink-0">Diskusikan Kebutuhan AI <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    @if ($concepts->isNotEmpty())
        <section id="contoh-sistem" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
            <x-public.corp-heading :index="$no['contoh']" label="Contoh Sistem" title="Contoh Konsep yang Dapat Kami Bangun" />
            @if ($conceptsAreDraft)
                <p class="mb-5 text-sm font-semibold text-brand-300" role="status">Draf: bagian ini hanya terlihat oleh admin.</p>
            @endif
            @php $conSpan = ['md:col-span-4 md:row-span-2 bento-arch', 'md:col-span-5 bento-leaf', 'md:col-span-3 bento-pill', 'md:col-span-8 bento-leaf-r', 'md:col-span-6 bento-pill', 'md:col-span-6 bento-leaf']; @endphp
            <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5">
                @foreach ($concepts as $concept)
                    <article class="flex flex-col bento-card {{ $conSpan[$loop->index % 6] }} p-6 md:p-8">
                        @if ($loop->index % 6 === 0)<x-public.rc-art type="bars" />@endif
                        <a href="{{ route('software-examples.show', $concept) }}" class="block mb-4">
                            <span class="block font-mono text-[11px] uppercase tracking-[0.1em] text-brand-300 mb-2">{{ $concept->category }}</span>
                            <span class="block font-display font-bold text-lg leading-snug text-white mb-2">{{ $concept->title }}</span>
                            <span class="block text-sm text-white/65 leading-relaxed">{{ $concept->card_summary }}</span>
                        </a>
                        <a href="{{ \App\Support\WhatsApp::url('Halo, saya mau sistem seperti contoh ' . $concept->title . '.') }}" target="_blank" rel="noopener" class="mt-auto text-sm font-semibold text-brand-300 hover:text-brand-200">Mau yang seperti ini <span aria-hidden="true">&rarr;</span></a>
                    </article>
                @endforeach
            </div>
            <p class="mt-4 text-sm text-white/55">Contoh konsep, bukan proyek klien.</p>
        </section>
    @endif

    {{-- How it works --}}
    <section class="border-y border-white/10 bg-space-deep/60 py-12 md:py-16">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.corp-heading :index="$no['proses']" label="Cara Kerja" title="Cara Kerjanya" />
            <ol class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-white/15 border border-white/15">
                @foreach ($process as $i => $step)
                    <li data-reveal class="bg-space-void p-5 flex flex-col min-h-[9rem]">
                        <span class="font-mono text-sm text-brand-300 mb-4">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="font-display font-bold text-lg leading-snug text-white mb-2">{{ $step['title'] }}</h3>
                        <p class="text-sm text-white/70 leading-relaxed mt-auto">{{ $step['output'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Pricing is handled in conversation --}}
    <section id="harga" class="force-dark corp-band scroll-mt-20 text-white">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16 flex flex-col md:flex-row md:items-center gap-6 md:gap-10">
            <div class="flex-1">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-white/70 mb-3">{{ $no['harga'] }} &nbsp; Harga</p>
                <h2 class="font-display font-bold text-2xl md:text-4xl leading-[1.12] text-white mb-3 [text-wrap:balance]">Biaya Tergantung Kebutuhan</h2>
                <p class="text-white/80">DP 50% di awal, sisanya setelah sistem selesai dan siap dipakai.</p>
            </div>
            <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill shrink-0">Minta Estimasi Biaya <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-16">
            <div class="lg:col-span-4">
                <x-public.corp-heading :index="$no['faq']" label="FAQ" title="Pertanyaan Umum" class="!mb-0" />
            </div>
            <div class="lg:col-span-8 border-t border-white/15">
                @foreach ($faqs as $faq)
                    <details class="group border-b border-white/15">
                        <summary class="flex items-start justify-between gap-6 py-5 cursor-pointer list-none font-display font-bold text-lg text-white [&::-webkit-details-marker]:hidden">
                            {{ $faq['question'] }}
                            <span class="text-brand-300 text-xl leading-none transition-transform duration-200 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="pb-6 text-white/65 leading-relaxed max-w-2xl">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <x-public.contact-cta
        eyebrow="Mulai dari Diskusi"
        button="Diskusikan Kebutuhan Sistem"
        title="Punya Proses yang Mau Dirapikan?"
        description="Ceritakan kendalanya. Kami bantu cek apakah software custom yang Anda butuhkan."
        service-interested="Software Custom"
        :message="\App\Support\WhatsApp::SOFTWARE"
    />
</x-layouts.public>
