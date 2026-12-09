@php
    // Headings are numbered in order, with or without the concept section.
    $sections = array_merge(['solusi', 'ai'], $concepts->isNotEmpty() ? ['contoh'] : [], ['proses', 'portfolio', 'harga', 'diagnosis', 'perbandingan', 'faq', 'panduan']);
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
    $whatsappUrl = ($settings['contact']['whatsapp_number'] ?? null)
        ? 'https://wa.me/' . $settings['contact']['whatsapp_number'] . '?text=' . rawurlencode(\App\Support\WhatsApp::PRICING)
        : null;

    $capabilities = [
        ['title' => 'Custom Business Applications', 'example' => 'Aplikasi untuk alur operasional tertentu'],
        ['title' => 'Management & Information Systems', 'example' => 'Data, aktivitas, dan informasi dalam satu platform'],
        ['title' => 'Workflow Automation', 'example' => 'Alur kerja terstruktur dan otomatis'],
        ['title' => 'AI-Powered Applications', 'example' => 'Dokumen, analisis, chatbot'],
    ];

    $pains = [
        ['title' => 'Data tersebar di berbagai tempat', 'text' => 'Informasi penting tersimpan di spreadsheet, dokumen, atau aplikasi yang tidak saling terhubung.'],
        ['title' => 'Pekerjaan berulang menyita waktu', 'text' => 'Aktivitas administratif masih dilakukan secara manual.'],
        ['title' => 'Proses sulit dipantau', 'text' => 'Anda harus mengumpulkan informasi dari berbagai pihak untuk mengetahui perkembangan pekerjaan.'],
        ['title' => 'Aplikasi yang tersedia tidak sesuai kebutuhan', 'text' => 'Fitur dan alur kerja aplikasi siap pakai tidak sepenuhnya cocok dengan proses bisnis Anda.'],
    ];

    $divisions = ['Operasional', 'IT', 'Keuangan', 'Audit', 'SDM', 'Sales', 'Gudang', 'Manajemen'];

    $checks = [
        'Gangguan, kesalahan, atau kecurangan baru diketahui setelah ada kerugian',
        'Tidak ada aplikasi di pasaran yang benar-benar sesuai kebutuhan kami',
        'Data yang sama diinput ulang di beberapa file atau aplikasi',
        'Sistem yang kami pakai tidak saling terhubung',
        'Persetujuan tertahan karena menunggu tanda tangan atau balasan chat',
        'Tim lapangan baru bisa melapor setelah kembali ke kantor',
        'Biaya lisensi aplikasi terus naik mengikuti jumlah pengguna',
        'Ada proses penting yang hanya dipahami satu orang',
    ];

    $solutions = [
        ['name' => 'Custom Business Applications', 'text' => 'Aplikasi bisnis yang dirancang untuk kebutuhan dan alur operasional tertentu.'],
        ['name' => 'Management & Information Systems', 'text' => 'Sistem untuk membantu pengelolaan data, aktivitas, dan informasi bisnis dalam satu platform.'],
        ['name' => 'Workflow Automation', 'text' => 'Mengurangi pekerjaan berulang melalui alur kerja yang terstruktur dan otomatis.'],
        ['name' => 'AI-Powered Applications', 'text' => 'Mengintegrasikan kemampuan AI ke dalam aplikasi untuk mendukung pemrosesan dokumen, analisis informasi, chatbot, atau kebutuhan lain yang sesuai.'],
    ];

    $comparison = [
        ['label' => 'Tepat untuk', 'saas' => 'Kebutuhan umum', 'custom' => 'Proses khas perusahaan', 'team' => 'Software sebagai inti bisnis'],
        ['label' => 'Biaya awal', 'saas' => 'Rendah', 'custom' => 'Perlu investasi, bisa bertahap', 'team' => 'Rekrutmen dan gaji'],
        ['label' => 'Biaya berjalan', 'saas' => 'Sering mengikuti jumlah pengguna', 'custom' => 'Server dan perawatan', 'team' => 'Gaji tetap tim'],
        ['label' => 'Kecocokan proses', 'saas' => 'Anda menyesuaikan diri', 'custom' => 'Sistem mengikuti Anda', 'team' => 'Sistem mengikuti Anda'],
        ['label' => 'Mulai dipakai', 'saas' => 'Paling cepat', 'custom' => 'Sesuai tahap yang disepakati', 'team' => 'Setelah tim terbentuk'],
    ];

    $process = [
        ['title' => 'Diskusi Kebutuhan', 'output' => 'Ceritakan proses bisnis, kendala, dan pekerjaan yang ingin Anda perbaiki.'],
        ['title' => 'Analisis dan Perencanaan', 'output' => 'Kami membantu mengidentifikasi kebutuhan sistem, fitur, dan pendekatan pengembangan yang sesuai.'],
        ['title' => 'Pengembangan Sistem', 'output' => 'Sistem dikembangkan berdasarkan kebutuhan dan ruang lingkup proyek yang telah disepakati.'],
        ['title' => 'Penyelesaian dan Penyerahan', 'output' => 'Setelah sistem selesai dan siap digunakan, proyek diserahkan sesuai kesepakatan.'],
    ];

    $faqs = [
        ['question' => 'Apa itu software custom?', 'answer' => 'Software custom adalah aplikasi atau sistem yang dikembangkan berdasarkan kebutuhan dan proses kerja tertentu, bukan sekadar menggunakan fitur standar aplikasi siap pakai.'],
        ['question' => 'Apakah ExodineWeb bisa membuat aplikasi dari nol?', 'answer' => 'Kami mengembangkan software berdasarkan kebutuhan proyek, mulai dari perencanaan hingga sistem selesai dan siap digunakan.'],
        ['question' => 'Apakah software custom bisa menggunakan AI?', 'answer' => 'Bisa, jika kebutuhan dan kelayakan teknisnya sesuai. AI dapat diintegrasikan sebagai bagian dari aplikasi atau alur kerja bisnis.'],
        ['question' => 'Apakah bisa mengembangkan sistem yang sudah ada?', 'answer' => 'Kebutuhan pengembangan atau integrasi dengan sistem yang sudah ada dapat didiskusikan dan dievaluasi terlebih dahulu.'],
        ['question' => 'Berapa biaya pembuatan software custom?', 'answer' => 'Biaya ditentukan berdasarkan fitur, kompleksitas, integrasi, dan ruang lingkup proyek. Konsultasikan kebutuhan Anda untuk mendapatkan estimasi.'],
        ['question' => 'Bagaimana sistem pembayarannya?', 'answer' => 'Pembayaran dilakukan dengan DP 50%. Pelunasan dibayarkan setelah sistem selesai dan siap digunakan.'],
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
    accent="blue"
    :seo-title="$service->seo_title ?: $service->name"
    :seo-description="$service->seo_description ?: $service->short_description"
    :seo-image="$service->image"
    :seo-json-ld="[$serviceJsonLd, $faqJsonLd]"
>
    {{-- Hero: the claim on the left, what can be built on the right --}}
    <section class="corp-hero relative overflow-hidden pt-24 md:pt-28 pb-10 md:pb-14 border-b border-white/10">
        <img src="/images/software/server-rack.webp" alt="" aria-hidden="true" width="1280" height="852" class="corp-photo absolute inset-y-0 right-0 h-full w-full lg:w-3/4 object-cover">
        <div class="corp-photo-fade absolute inset-0" aria-hidden="true"></div>
        <div class="relative max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.breadcrumbs :items="$breadcrumbItems" variant="space" />
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7">
                    <p data-reveal-load class="font-mono text-[11px] uppercase tracking-[0.14em] text-brand-300 mb-6">Software Custom Development</p>
                    <h1 data-reveal-load class="font-display font-bold text-[2.15rem] sm:text-5xl xl:text-[3.75rem] leading-[1.08] text-white mb-6 [text-wrap:balance]">Sistem Bisnis yang Dibangun Sesuai Cara Kerja Anda.</h1>
                    <div data-reveal-load style="--d: 120ms" class="max-w-2xl mb-9 space-y-3 text-lg text-white/70 leading-relaxed">
                        <p>Setiap bisnis memiliki proses operasional yang berbeda. Ketika aplikasi yang tersedia tidak mampu mengakomodasi kebutuhan tersebut, Anda membutuhkan sistem yang dirancang sesuai alur kerja bisnis Anda.</p>
                        <p>ExodineWeb membantu mengembangkan software custom, aplikasi bisnis, dan otomasi proses kerja untuk membantu operasional menjadi lebih terstruktur.</p>
                    </div>
                    <div data-reveal-load style="--d: 200ms" class="flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill">Konsultasikan Kebutuhan Sistem <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
                        <a href="{{ $concepts->isNotEmpty() ? '#contoh-sistem' : '#solusi' }}" class="btn-space btn-space--lg btn-space--glass">Lihat Contoh Sistem <span class="btn-space__arrow" aria-hidden="true">&darr;</span></a>
                    </div>
                </div>

                <aside data-reveal-load style="--d: 160ms" class="lg:col-span-5 corp-ledger" aria-label="Yang bisa kami bangun">
                    <p class="border-b border-white/15 pb-3 mb-1 font-mono text-[11px] uppercase tracking-[0.14em] text-white/60">Yang bisa kami bangun</p>
                    <ul>
                        @foreach ($capabilities as $item)
                            <li class="py-3 border-b border-white/10">
                                <span class="block font-display font-bold text-white">{{ $item['title'] }}</span>
                                <span class="block text-sm text-white/60">{{ $item['example'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="#solusi" class="group inline-flex items-center gap-2 mt-4 text-sm font-semibold text-brand-300 hover:text-brand-200">Lihat selengkapnya <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span></a>
                </aside>
            </div>
        </div>
    </section>

    {{-- Who it is for: departments, deliberately not a client-logo strip --}}
    <section class="border-b border-white/10 bg-space-deep/60">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8 py-5 flex flex-col lg:flex-row lg:items-center gap-3 lg:gap-8">
            <p class="text-sm text-white/60 shrink-0">Bisa dirancang untuk kebutuhan:</p>
            <ul class="flex flex-wrap gap-x-6 gap-y-1.5">
                @foreach ($divisions as $division)
                    <li class="font-semibold text-white/85">{{ $division }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- the pain, in the words of the people who live with it --}}
    <section class="max-w-[1320px] mx-auto px-4 md:px-8 pt-12 md:pt-16">
        <x-public.corp-heading label="Masalah" title="Bisnis Berkembang, tetapi Sistem Kerjanya Masih Terbatas?">
        <p data-reveal class="text-white/70 max-w-3xl mt-4">Ketika operasional semakin kompleks, cara kerja yang sebelumnya terasa cukup bisa mulai menimbulkan hambatan.</p></x-public.corp-heading>
        <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($pains as $pain)
                <li data-reveal class="rounded-sm border border-white/15 bg-space-deep p-5">
                    <p class="font-display font-bold text-lg leading-snug text-white mb-2">{{ $pain['title'] }}</p>
                    <p class="text-sm text-white/65 leading-relaxed">{{ $pain['text'] }}</p>
                </li>
            @endforeach
        </ul>
        <p data-reveal class="mt-6 text-white/80 max-w-3xl">Anda tidak selalu membutuhkan lebih banyak aplikasi. Terkadang, yang dibutuhkan adalah satu sistem yang dirancang untuk menyelesaikan masalah yang tepat.</p>
    </section>

    {{-- what we build --}}
    <section id="solusi" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <x-public.corp-heading :index="$no['solusi']" label="Solusi" title="Kami Membangun Sistem Berdasarkan Kebutuhan Bisnis Anda.">
        <p data-reveal class="text-white/70 max-w-3xl mt-4">Bukan memaksakan bisnis mengikuti fitur aplikasi, tetapi merancang aplikasi berdasarkan proses kerja yang memang dibutuhkan.</p></x-public.corp-heading>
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
        <p data-reveal class="mt-6 text-white/65 max-w-3xl">Setiap fitur dan integrasi disesuaikan dengan kebutuhan serta kelayakan teknis proyek. Lihat juga <a href="/blog/contoh-software-custom-perusahaan" class="text-brand-300 underline underline-offset-4 hover:text-brand-200">contoh software custom</a> dan <a href="/blog/pembuatan-aplikasi-perusahaan" class="text-brand-300 underline underline-offset-4 hover:text-brand-200">cara memilih platform aplikasi</a>.</p>
    </section>

    {{-- AI is part of software custom, so it lives here and not on its own page --}}
    @include('partials.public.ai-in-software')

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

    {{-- how it works --}}
    <section class="border-y border-white/10 bg-space-deep/60 py-12 md:py-16">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.corp-heading :index="$no['proses']" label="Cara Kerja" title="Dari Masalah Operasional Menjadi Sistem yang Dapat Digunakan." />
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-white/15 border border-white/15">
                @foreach ($process as $i => $step)
                    <li data-reveal class="bg-space-void p-5 flex flex-col min-h-[12rem]">
                        <span class="font-mono text-sm text-brand-300 mb-6">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="font-display font-bold text-lg leading-snug text-white mb-3">{{ $step['title'] }}</h3>
                        <p class="text-sm text-white/70 leading-relaxed mt-auto">{{ $step['output'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- portfolio / capability --}}
    <section class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <x-public.corp-heading :index="$no['portfolio']" label="Portofolio" title="Lihat Pendekatan Pengembangan Sistem Kami.">
        <p data-reveal class="text-white/70 max-w-3xl mt-4">Setiap sistem memiliki tujuan dan kebutuhan yang berbeda. Lihat beberapa proyek dan contoh kapabilitas untuk memahami pendekatan pengembangan yang dapat diterapkan.</p></x-public.corp-heading>
        <a data-reveal href="/portfolio" class="btn-space btn-space--lg btn-space--glass">Lihat Portfolio <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
    </section>

    {{-- pricing is handled in conversation --}}
    <section id="harga" class="force-dark corp-band scroll-mt-20 text-white">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-white/70 mb-4">{{ $no['harga'] }} &nbsp; Harga</p>
            <h2 class="font-display font-bold text-2xl md:text-4xl leading-[1.12] text-white mb-4 [text-wrap:balance]">Setiap Sistem Memiliki Kebutuhan yang Berbeda.</h2>
            <div class="max-w-2xl space-y-3 text-white/80 md:text-lg leading-relaxed mb-8">
                <p>Biaya pengembangan software custom ditentukan berdasarkan kompleksitas sistem, kebutuhan fitur, integrasi, dan ruang lingkup pekerjaan.</p>
                <p>Karena itu, kami tidak menggunakan satu harga tetap untuk semua jenis sistem.</p>
            </div>
            <p class="text-white mb-8 font-semibold">Pembayaran: DP 50% di awal, dan pelunasan setelah sistem selesai serta siap digunakan.</p>
            <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill">Minta Estimasi Biaya <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    {{-- Before/after: what the same report looks like today and with a system --}}
    <section class="border-y border-white/10 bg-space-deep/60 py-12 md:py-16">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.corp-heading label="Sebelum dan Sesudah" title="Data yang Sama, Cara Kerja yang Berbeda" />
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                {{-- Today: scattered spreadsheet --}}
                <figure data-reveal class="rounded-sm border border-white/15 bg-space-void overflow-hidden flex flex-col">
                    <figcaption class="flex items-center justify-between gap-3 border-b border-white/15 px-4 py-3 text-sm">
                        <span class="font-semibold text-white">Hari ini</span>
                        <span class="font-mono text-xs text-white/55 truncate">laporan_final_revisi3 (2).xlsx</span>
                    </figcaption>
                    <div class="overflow-x-auto" aria-hidden="true">
                        <table class="corp-sheet w-full min-w-[420px] font-mono text-xs">
                            <tr><th>Cabang</th><th>Stok sistem</th><th>Stok gudang</th><th>Status</th></tr>
                            <tr><td>Jakarta</td><td>1.240</td><td class="is-warn">1.198</td><td class="is-warn">Selisih</td></tr>
                            <tr><td>Bandung</td><td>860</td><td>860</td><td>Cek ulang?</td></tr>
                            <tr><td>Surabaya</td><td class="is-warn">#REF!</td><td>532</td><td class="is-warn">Tanya Pak Budi</td></tr>
                            <tr><td>Medan</td><td>415</td><td class="is-warn">kosong</td><td class="is-warn">Belum dikirim</td></tr>
                            <tr><td>Makassar</td><td>298</td><td>301</td><td class="is-warn">Selisih</td></tr>
                        </table>
                    </div>
                    <ul class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-white/10 border-t border-white/15 mt-auto text-sm text-white/70">
                        <li class="bg-space-void px-4 py-3">Direkap manual tiap akhir bulan</li>
                        <li class="bg-space-void px-4 py-3">Beberapa versi file beredar</li>
                        <li class="bg-space-void px-4 py-3">Bergantung pada satu orang</li>
                    </ul>
                </figure>

                {{-- With a system: one live dashboard --}}
                <figure data-reveal data-reveal-delay="80" class="rounded-sm border border-brand-400/60 bg-space-void overflow-hidden flex flex-col">
                    <figcaption class="flex items-center justify-between gap-3 border-b border-white/15 px-4 py-3 text-sm">
                        <span class="font-semibold text-white">Dengan sistem</span>
                        <span class="flex items-center gap-2 font-mono text-xs text-brand-300"><span class="w-1.5 h-1.5 rounded-full bg-brand-400"></span>Data terkini</span>
                    </figcaption>
                    <div class="p-4 flex-1" aria-hidden="true">
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <div class="rounded-sm bg-space-panel p-3"><p class="text-[11px] text-white/60 mb-1">Total stok</p><p class="font-mono text-lg text-white">3.345</p></div>
                            <div class="rounded-sm bg-space-panel p-3"><p class="text-[11px] text-white/60 mb-1">Perlu dicek</p><p class="font-mono text-lg text-brand-300">2</p></div>
                            <div class="rounded-sm bg-space-panel p-3"><p class="text-[11px] text-white/60 mb-1">Menunggu ACC</p><p class="font-mono text-lg text-white">4</p></div>
                        </div>
                        <div class="flex items-end gap-2 h-24 border-b border-white/15">
                            @foreach ([['Jkt', 92], ['Bdg', 64], ['Sby', 40], ['Mdn', 31], ['Mks', 22]] as [$city, $bar])
                                <div class="flex-1 h-full flex flex-col justify-end items-center gap-1">
                                    <span class="w-full rounded-t-sm bg-brand-400" style="height: {{ $bar }}%"></span>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex gap-2 pt-1 font-mono text-[11px] text-white/55 text-center">
                            @foreach (['Jkt', 'Bdg', 'Sby', 'Mdn', 'Mks'] as $city)<span class="flex-1">{{ $city }}</span>@endforeach
                        </div>
                    </div>
                    <ul class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-white/10 border-t border-white/15 mt-auto text-sm text-white/85">
                        <li class="bg-space-void px-4 py-3">Satu sumber data</li>
                        <li class="bg-space-void px-4 py-3">Selisih langsung ditandai</li>
                        <li class="bg-space-void px-4 py-3">Bisa diakses sesuai peran</li>
                    </ul>
                </figure>
            </div>
            <p class="mt-3 text-xs text-white/50">Contoh tampilan dengan data ilustrasi, bukan data klien.</p>
        </div>
    </section>

    {{-- self-diagnosis; the verdict can honestly say "not yet" --}}
    <section id="diagnosis" class="force-dark corp-band scroll-mt-20 py-12 md:py-16 text-white">
        <div class="max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.corp-heading :index="$no['diagnosis']" label="Diagnosis" title="Apakah Perusahaan Anda Sudah Membutuhkannya?" />
            <div data-need-check class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                <fieldset class="lg:col-span-7">
                    <legend class="text-white/80 mb-5">Centang yang terjadi di perusahaan Anda saat ini.</legend>
                    <div class="border-t border-white/25">
                        @foreach ($checks as $check)
                            <label class="flex items-start gap-4 border-b border-white/25 py-4 cursor-pointer transition-colors hover:bg-white/5">
                                <input type="checkbox" class="corp-check mt-0.5 shrink-0">
                                <span class="text-white/90 md:text-lg leading-snug">{{ $check }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="lg:col-span-5 lg:sticky lg:top-24 bg-space-void p-6 md:p-8 rounded-sm" aria-live="polite">
                    <p class="flex items-baseline justify-between font-mono text-[11px] uppercase tracking-[0.14em] text-white/60 mb-3">
                        <span>Hasil</span>
                        <span><span data-need-count class="text-white">0</span> dari {{ count($checks) }}</span>
                    </p>
                    <div class="h-1 bg-white/15 mb-6" aria-hidden="true"><div data-need-bar class="h-full bg-brand-400 transition-all duration-300" style="width: 0%"></div></div>
                    <div data-need-verdict="0">
                        <p class="font-display font-bold text-2xl text-white mb-2">Belum terlihat mendesak</p>
                        <p class="text-white/70 leading-relaxed">Bila hanya sedikit yang terasa, aplikasi yang ada mungkin masih cukup. Centang kondisi yang sesuai untuk melihat hasilnya.</p>
                    </div>
                    <div data-need-verdict="1" class="hidden">
                        <p class="font-display font-bold text-2xl text-white mb-2">Layak dievaluasi</p>
                        <p class="text-white/70 leading-relaxed">Hambatannya mulai berulang. Sekarang saat yang baik untuk menghitung biayanya, sebelum masalah ini membesar bersama bisnis Anda.</p>
                    </div>
                    <div data-need-verdict="2" class="hidden">
                        <p class="font-display font-bold text-2xl text-white mb-2">Proses Anda sudah membebani bisnis</p>
                        <p class="text-white/70 leading-relaxed">Kondisi ini biasanya tidak membaik dengan sendirinya. Saat tim dan transaksi bertambah, bebannya ikut bertambah. Sebaiknya segera dipetakan.</p>
                    </div>
                    <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--pill mt-6">Bahas Hasil Ini <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
                </div>
            </div>
        </div>
    </section>

    {{-- honest comparison --}}
    <section class="max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <x-public.corp-heading :index="$no['perbandingan']" label="Perbandingan" title="Tiga Pilihan, dan Kapan Masing-Masing Tepat" />
        <div data-reveal class="overflow-x-auto" tabindex="0" role="region" aria-label="Tabel perbandingan pilihan software">
            <table class="w-full min-w-[720px] text-left border-collapse">
                <thead>
                    <tr>
                        <th scope="col" class="w-[19%] py-4 pr-4 font-mono text-[11px] font-normal uppercase tracking-[0.14em] text-white/55 align-bottom">Kriteria</th>
                        <th scope="col" class="w-[27%] p-4 font-display font-bold text-lg text-white align-bottom">Langganan aplikasi</th>
                        <th scope="col" class="w-[27%] p-4 bg-brand-400/15 border-t-2 border-brand-400 align-bottom">
                            <span class="block font-mono text-[11px] font-normal uppercase tracking-[0.1em] text-brand-300 mb-1">Bersama ExodineWeb</span>
                            <span class="font-display font-bold text-lg text-white">Software custom</span>
                        </th>
                        <th scope="col" class="w-[27%] p-4 font-display font-bold text-lg text-white align-bottom">Tim internal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($comparison as $row)
                        <tr class="border-t border-white/15">
                            <th scope="row" class="py-4 pr-4 text-sm font-semibold text-white/70 align-top">{{ $row['label'] }}</th>
                            <td class="p-4 text-white/65 align-top">{{ $row['saas'] }}</td>
                            <td class="p-4 text-white font-semibold bg-brand-400/15 align-top">{{ $row['custom'] }}</td>
                            <td class="p-4 text-white/65 align-top">{{ $row['team'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p data-reveal class="mt-7 text-white/65 max-w-3xl">Kalau aplikasi yang sudah ada ternyata cukup untuk kebutuhan Anda, kami akan menyampaikannya saat diskusi awal.</p>
    </section>

    <section class="max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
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

    @if ($relatedPosts->isNotEmpty())
        <section class="max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
            <x-public.corp-heading :index="$no['panduan']" label="Panduan" title="Bahan untuk Rapat Internal Anda" />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($relatedPosts as $post)
                    <a href="/blog/{{ $post->slug }}" data-reveal class="group block">
                        <div class="aspect-[16/9] rounded-sm overflow-hidden bg-space-panel mb-4">
                            @if ($post->featured_image)
                                <img src="{{ \App\Support\Img::url($post->featured_image, 960) }}" srcset="{{ \App\Support\Img::srcset($post->featured_image, [480, 960]) }}" sizes="(min-width: 768px) 33vw, 100vw" alt="{{ $post->featured_image_alt ?: $post->title }}" width="640" height="360" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                            @endif
                        </div>
                        <h3 class="font-display font-bold text-xl leading-snug text-white mb-2 transition-colors group-hover:text-brand-300">{{ $post->title }}</h3>
                        <p class="text-sm text-white/60 leading-relaxed">{{ $post->excerpt }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <x-public.contact-cta
        eyebrow="Mulai dari Diskusi"
        button="Konsultasikan Kebutuhan Sistem"
        title="Punya Proses Bisnis yang Perlu Dibuat Lebih Terstruktur?"
        description="Ceritakan kendala operasional dan kebutuhan sistem Anda. Mari diskusikan pendekatan pengembangan yang paling masuk akal untuk bisnis Anda. Diskusi awal untuk memahami kebutuhan dan kemungkinan solusi."
        service-interested="Software Custom"
        :message="\App\Support\WhatsApp::SOFTWARE"
    />
</x-layouts.public>
