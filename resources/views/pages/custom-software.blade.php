@php
    // Headings are numbered in order, with or without the concept section.
    $sections = array_merge(['solusi'], $concepts->isNotEmpty() ? ['contoh'] : [], ['proses', 'portfolio', 'harga', 'faq']);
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

    $capabilities = [
        ['title' => 'Aplikasi bisnis', 'example' => 'Untuk alur kerja khusus di bisnis Anda'],
        ['title' => 'Sistem data dan laporan', 'example' => 'Data rapi di satu tempat'],
        ['title' => 'Otomasi kerja', 'example' => 'Tugas berulang jalan sendiri'],
        ['title' => 'Fitur AI', 'example' => 'Chatbot, baca dokumen'],
    ];

    $pains = [
        ['title' => 'Data tersebar di mana-mana', 'text' => 'Pesanan dan stok dicatat di spreadsheet dan chat, angkanya beda-beda.'],
        ['title' => 'Kerjaan manual berulang', 'text' => 'Rekap laporan tiap minggu masih dikerjakan manual.'],
        ['title' => 'Sulit dipantau', 'text' => 'Mau tahu progres harus tanya satu per satu.'],
        ['title' => 'Aplikasi siap pakai kurang pas', 'text' => 'Banyak fitur yang tidak dipakai, tapi yang dibutuhkan tidak ada.'],
    ];

    $solutions = [
        ['name' => 'Aplikasi untuk Alur Kerja Khusus', 'text' => 'Dibuat untuk proses yang tidak dicakup aplikasi siap pakai.'],
        ['name' => 'Data Rapi dan Laporan Otomatis', 'text' => 'Data bisnis tersimpan di satu tempat, laporannya tersusun sendiri.'],
        ['name' => 'Tugas Berulang Jalan Sendiri', 'text' => 'Tim bisa fokus ke hal lain.'],
        ['name' => 'Fitur AI (Kalau Cocok)', 'text' => 'Chatbot, baca dokumen, dan fitur AI lain di dalam aplikasi, kalau memang cocok.'],
    ];

    $aiExplore = [
        'Chatbot yang menjawab pertanyaan pelanggan',
        'Membaca dan mengambil data dari dokumen',
        'Membantu menganalisis informasi',
        'Menambahkan AI ke aplikasi yang sudah ada',
        'Otomasi kerja yang melibatkan pemrosesan informasi',
    ];

    $process = [
        ['title' => 'Ngobrol Kebutuhan', 'output' => 'Ceritakan proses dan kendala Anda.'],
        ['title' => 'Rencana', 'output' => 'Kami petakan fitur dan cara pengerjaannya.'],
        ['title' => 'Pengerjaan', 'output' => 'Dibuat sesuai ruang lingkup yang disepakati.'],
        ['title' => 'Serah Terima', 'output' => 'Setelah selesai dan siap dipakai, sistem diserahkan.'],
    ];

    $faqs = [
        ['question' => 'Apa itu software custom?', 'answer' => 'Aplikasi atau sistem yang dibuat sesuai kebutuhan dan cara kerja Anda, bukan sekadar memakai fitur standar aplikasi siap pakai.'],
        ['question' => 'Bisa dibuat dari nol?', 'answer' => 'Bisa. Kami kerjakan dari perencanaan sampai sistem selesai dan siap dipakai.'],
        ['question' => 'Bisa pakai AI?', 'answer' => 'Bisa, kalau kebutuhan dan kondisi teknisnya cocok. Dicek dulu per proyek.'],
        ['question' => 'Bisa mengembangkan sistem yang sudah ada?', 'answer' => 'Bisa dibahas dulu. Kami evaluasi sistem Anda sebelum memutuskan.'],
        ['question' => 'Berapa biayanya?', 'answer' => 'Tergantung fitur, integrasi, dan ruang lingkup. Konsultasikan kebutuhan Anda untuk mendapat estimasi.'],
        ['question' => 'Bagaimana pembayarannya?', 'answer' => 'DP 50% di awal. Pelunasan setelah sistem selesai dan siap dipakai.'],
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
    {{-- Hero --}}
    <section class="corp-hero relative overflow-hidden pt-24 md:pt-28 pb-10 md:pb-14 border-b border-white/10">
        <img src="/images/software/server-rack.webp" alt="" aria-hidden="true" width="1280" height="852" class="corp-photo absolute inset-y-0 right-0 h-full w-full lg:w-3/4 object-cover">
        <div class="corp-photo-fade absolute inset-0" aria-hidden="true"></div>
        <div class="relative max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.breadcrumbs :items="$breadcrumbItems" variant="space" />
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7">
                    <p data-reveal-load class="font-mono text-[11px] uppercase tracking-[0.14em] text-brand-300 mb-6">Software Custom</p>
                    <h1 data-reveal-load class="font-display font-bold text-[2.15rem] sm:text-5xl xl:text-[3.75rem] leading-[1.08] text-white mb-6 [text-wrap:balance]">Rapikan Pekerjaan Bisnis dalam Satu Sistem yang Dibuat untuk Anda.</h1>
                    <p data-reveal-load style="--d: 120ms" class="text-lg text-white/70 leading-relaxed max-w-2xl mb-9">Data tersebar, kerjaan manual berulang, atau aplikasi siap pakai yang kurang pas? Kami buatkan sistem yang mengikuti cara kerja Anda.</p>
                    <div data-reveal-load style="--d: 200ms" class="flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill">Diskusikan Kebutuhan Sistem <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
                        <a href="{{ $concepts->isNotEmpty() ? '#contoh-sistem' : '#solusi' }}" class="btn-space btn-space--lg btn-space--glass">Lihat Contoh Sistem <span class="btn-space__arrow" aria-hidden="true">&darr;</span></a>
                    </div>
                </div>

                <aside data-reveal-load style="--d: 160ms" class="lg:col-span-5 corp-ledger" aria-label="Yang bisa kami buat">
                    <p class="border-b border-white/15 pb-3 mb-1 font-mono text-[11px] uppercase tracking-[0.14em] text-white/60">Yang bisa kami buat</p>
                    <ul>
                        @foreach ($capabilities as $item)
                            <li class="py-3 border-b border-white/10">
                                <span class="block font-display font-bold text-white">{{ $item['title'] }}</span>
                                <span class="block text-sm text-white/60">{{ $item['example'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    {{-- Problem --}}
    <section class="max-w-[1320px] mx-auto px-4 md:px-8 pt-12 md:pt-16">
        <x-public.corp-heading label="Masalah" title="Kerja Mulai Terasa Ribet?" />
        <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($pains as $pain)
                <li data-reveal class="rounded-sm border border-white/15 bg-space-deep p-5">
                    <p class="font-display font-bold text-lg leading-snug text-white mb-2">{{ $pain['title'] }}</p>
                    <p class="text-sm text-white/65 leading-relaxed">{{ $pain['text'] }}</p>
                </li>
            @endforeach
        </ul>
        <p data-reveal class="mt-6 text-white/80 max-w-3xl">Kadang yang dibutuhkan bukan lebih banyak aplikasi, tapi satu sistem yang pas.</p>
    </section>

    {{-- What we build, with AI as one of the options --}}
    <section id="solusi" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <x-public.corp-heading :index="$no['solusi']" label="Solusi" title="Yang Bisa Kami Buat" />
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($solutions as $group)
                <article data-reveal class="flex flex-col rounded-sm border border-white/10 bg-space-deep overflow-hidden">
                    <div class="bg-brand-400/15 px-5 py-4 border-b border-white/10">
                        <h3 class="font-display font-bold text-xl leading-snug text-white">{{ $group['name'] }}</h3>
                    </div>
                    <p class="px-5 py-4 text-sm text-white/80 leading-relaxed">{{ $group['text'] }}</p>
                </article>
            @endforeach
        </div>
        <p data-reveal class="mt-6 text-white/65 max-w-3xl">Kebutuhan Anda tidak ada di daftar? Ceritakan saja, kita cek bareng apakah bisa. Baca juga <a href="/blog/contoh-software-custom-perusahaan" class="text-brand-300 underline underline-offset-4 hover:text-brand-200">contoh software custom</a>.</p>

        <div id="solusi-ai" data-reveal class="scroll-mt-24 mt-10 rounded-sm border border-brand-400/40 bg-brand-400/10 p-6 md:p-8">
            <h3 class="font-display font-bold text-xl md:text-2xl text-white mb-2">Soal AI</h3>
            <p class="text-white/80 mb-4">Tidak semua bisnis butuh AI. Kalau cocok, ini contoh yang bisa ditambahkan ke aplikasi:</p>
            <ul class="text-white/80 space-y-3 mb-5">
                @foreach ($aiExplore as $item)
                    <li class="flex items-start gap-3"><span class="w-3 h-px bg-brand-400 shrink-0 mt-[0.8rem]" aria-hidden="true"></span><span>{{ $item }}</span></li>
                @endforeach
            </ul>
            <p class="text-white/65 mb-6">Cocok atau tidaknya dicek dulu per proyek.</p>
            <a href="{{ $aiUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--pill">Diskusikan Kebutuhan AI <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    @if ($concepts->isNotEmpty())
        <section id="contoh-sistem" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
            <x-public.corp-heading :index="$no['contoh']" label="Contoh Sistem" title="Contoh Konsep yang Dapat Kami Bangun" />
            @if ($conceptsAreDraft)
                <p class="mb-5 text-sm font-semibold text-brand-300" role="status">Draf: bagian ini hanya terlihat oleh admin.</p>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($concepts as $concept)
                    <article class="flex flex-col rounded-sm border border-white/15 bg-space-deep p-5 hover:border-brand-400">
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
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-white/15 border border-white/15">
                @foreach ($process as $i => $step)
                    <li data-reveal class="bg-space-void p-5 flex flex-col min-h-[10rem]">
                        <span class="font-mono text-sm text-brand-300 mb-6">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="font-display font-bold text-lg leading-snug text-white mb-3">{{ $step['title'] }}</h3>
                        <p class="text-sm text-white/70 leading-relaxed mt-auto">{{ $step['output'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Portfolio --}}
    <section class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <x-public.corp-heading :index="$no['portfolio']" label="Portofolio" title="Lihat Hasil Kerja Kami">
        <p data-reveal class="text-white/70 max-w-3xl mt-4">Lihat proyek yang sudah dikerjakan dan contoh sistem buatan kami. Contoh sistem adalah demonstrasi, bukan proyek klien.</p></x-public.corp-heading>
        <a data-reveal href="/portfolio" class="btn-space btn-space--lg btn-space--glass">Lihat Portfolio <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
    </section>

    {{-- Pricing is handled in conversation --}}
    <section id="harga" class="force-dark corp-band scroll-mt-20 text-white">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-white/70 mb-4">{{ $no['harga'] }} &nbsp; Harga</p>
            <h2 class="font-display font-bold text-2xl md:text-4xl leading-[1.12] text-white mb-4 [text-wrap:balance]">Biaya Tergantung Kebutuhan</h2>
            <p class="max-w-2xl text-white/80 md:text-lg leading-relaxed mb-4">Tiap sistem berbeda: fitur, integrasi, dan ruang lingkupnya. Jadi tidak ada satu harga tetap.</p>
            <p class="text-white mb-8 font-semibold">Pembayaran: DP 50% di awal, sisanya setelah sistem selesai dan siap dipakai.</p>
            <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill">Minta Estimasi Biaya <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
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
        button="Konsultasikan Kebutuhan Sistem"
        title="Punya Proses yang Mau Dirapikan?"
        description="Ceritakan proses yang mau dirapikan. Kami balas lewat WhatsApp dan bantu cek apakah software custom memang yang Anda butuhkan."
        service-interested="Software Custom"
        :message="\App\Support\WhatsApp::SOFTWARE"
    />
</x-layouts.public>
