{{--
    Two ways in, side by side: custom software (the main business) and AI
    solutions (the specialty). Each lane runs problem, impact, solution,
    what is built, next step. Websites are a supporting line below.
    Only capabilities the business already offers are listed here.
--}}
@php
    $lanes = [
        [
            'no' => '01',
            'name' => 'Software Custom',
            'span' => 'lg:col-span-7',
            'problem' => 'Pesanan, stok, dan laporan dicatat di spreadsheet dan chat. Angkanya berbeda di tiap tempat.',
            'impact' => 'Waktu tim habis untuk menyalin dan mencocokkan data, dan keputusan menunggu laporan yang disusun manual.',
            'solution' => 'Satu sistem yang dirancang mengikuti alur kerja perusahaan Anda, bukan memaksa tim menyesuaikan diri dengan software siap pakai.',
            'built' => ['Sistem pesanan, stok, dan laporan', 'Portal klien dan mitra', 'Dashboard pemantauan operasional', 'Sambungan antar sistem yang sudah dipakai'],
            'cta' => 'Diskusikan Kebutuhan Sistem Anda',
            'message' => \App\Support\WhatsApp::SOFTWARE,
            'detail' => '/jasa-software-custom',
        ],
        [
            'no' => '02',
            'name' => 'Solusi AI',
            'span' => 'lg:col-span-5',
            'problem' => 'Pertanyaan pelanggan yang sama dijawab berulang, dan dokumen masuk dibaca serta dikelompokkan satu per satu.',
            'impact' => 'Staf menjawab hal yang sama setiap hari, sementara pertanyaan yang butuh keputusan manusia antre.',
            'solution' => 'Asisten AI menangani pertanyaan umum dan pembacaan dokumen, lalu meneruskan ke staf saat perlu keputusan. Hasilnya tetap diperiksa orang.',
            'built' => ['Chatbot WhatsApp dengan serah-terima ke staf', 'Pembacaan dan pengelompokan dokumen', 'Asisten pencarian materi internal'],
            'cta' => 'Konsultasikan Solusi AI Anda',
            'message' => \App\Support\WhatsApp::AI,
            'detail' => '/jasa-software-custom#solusi-ai',
        ],
    ];
    // Presented as examples: every business has its own version of these problems.
    $labels = ['problem' => 'Contoh masalah', 'impact' => 'Contoh dampaknya', 'solution' => 'Cara kami menyelesaikan'];
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 border-t border-white/15">
    @foreach ($lanes as $lane)
        <article data-reveal class="{{ $lane['span'] }} py-8 md:py-10 {{ $loop->first ? 'lg:pr-10 lg:border-r lg:border-white/15' : 'lg:pl-10 border-t lg:border-t-0 border-white/15' }}">
            <header class="flex items-baseline gap-4 mb-8">
                <span class="font-mono text-xs text-brand-400" aria-hidden="true">{{ $lane['no'] }}</span>
                <h3 class="font-display font-bold text-2xl md:text-3xl text-white tracking-tight">{{ $lane['name'] }}</h3>
            </header>

            <dl class="space-y-5 mb-8">
                @foreach ($labels as $key => $label)
                    <div class="grid grid-cols-1 sm:grid-cols-[9rem_1fr] gap-x-6 gap-y-1">
                        <dt class="font-mono text-xs uppercase tracking-[0.14em] text-white/60 pt-1">{{ $label }}</dt>
                        <dd class="text-white/80 leading-relaxed">{{ $lane[$key] }}</dd>
                    </div>
                @endforeach
            </dl>

            <p class="font-mono text-xs uppercase tracking-[0.14em] text-white/60 mb-3">Contoh yang kami bangun</p>
            <ul class="text-sm text-white/80 space-y-2 mb-9">
                @foreach ($lane['built'] as $item)
                    <li class="flex items-start gap-3">
                        <span class="w-3 h-px bg-brand-400 shrink-0 mt-[0.7rem]" aria-hidden="true"></span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-x-6 gap-y-3">
                <a href="{{ \App\Support\WhatsApp::url($lane['message']) }}" target="_blank" rel="noopener" class="btn-space btn-space--pill">{{ $lane['cta'] }} <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
                <a href="{{ $lane['detail'] }}" class="text-brand-300 hover:text-brand-200 font-mono text-xs uppercase tracking-[0.14em] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded">Lihat detail layanan &rarr;</a>
            </div>
        </article>
    @endforeach
</div>

<div data-reveal class="border-t border-white/15 py-6 flex flex-col md:flex-row md:items-center gap-3 md:gap-8 text-white/80">
    <p class="font-mono text-xs uppercase tracking-[0.14em] text-white/60 shrink-0">Layanan pendukung</p>
    <p class="leading-relaxed">
        Butuh website perusahaan, company profile, atau landing page?
        <a href="/jasa-website" class="text-brand-300 hover:text-brand-200 underline underline-offset-4 decoration-white/30">Lihat layanan website</a>
        dan
        <a href="/harga" class="text-brand-300 hover:text-brand-200 underline underline-offset-4 decoration-white/30">paket harga</a>.
    </p>
</div>
