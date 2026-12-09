{{--
    Solusi AI: the practical side of AI for a business. Every statement here
    already appears on the three AI concept pages or on the software page:
    what AI does, where people stay in charge, what it connects to, and what
    it costs. Examples are concepts with illustrative data, not client work.
--}}
@php
    $breadcrumbItems = [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Solusi AI'],
    ];
    $consultUrl = \App\Support\WhatsApp::url(\App\Support\WhatsApp::AI);

    $helps = [
        'Menjawab pertanyaan umum dari informasi yang Anda siapkan',
        'Membaca dan mengelompokkan dokumen yang masuk',
        'Menjawab pertanyaan karyawan dari materi internal',
        'Menyusun draf tulisan untuk diperiksa',
    ];
    $people = [
        'Memutuskan hal yang butuh pertimbangan dan menangani percakapan yang rumit',
        'Memeriksa hasil sebelum dipakai: fakta, harga, dan janji kepada pelanggan',
        'Menyetujui draf sebelum tayang',
        'Melengkapi jawaban dari pertanyaan yang belum terjawab',
    ];

    $labels = [
        'task' => 'Tugas yang dibantu',
        'flow' => 'Cara kerjanya',
        'people' => 'Peran staf',
        'connects' => 'Tersambung ke',
        'benefit' => 'Manfaat praktis',
    ];

    $solutions = [
        [
            'name' => 'Asisten WhatsApp untuk pertanyaan pelanggan',
            'example' => 'chatbot-ai-bisnis',
            'task' => 'Menjawab pertanyaan yang sering masuk dan mencatat kebutuhan dasar pelanggan, seperti nama, kebutuhan, dan lokasi.',
            'flow' => 'Anda memberikan daftar produk, layanan, dan pertanyaan yang sering muncul. Pesan masuk dijawab sesuai informasi itu, lalu percakapan yang rumit diteruskan ke staf beserta riwayatnya.',
            'people' => 'Pelanggan bisa meminta bicara dengan orang kapan saja. Pertanyaan di luar data tidak dikarang, melainkan diteruskan. Selama staf menangani, asisten berhenti membalas.',
            'connects' => 'WhatsApp, lewat akses resmi WhatsApp Business Platform. Syarat nomor yang berlaku diperiksa dulu sebelum pengerjaan.',
            'benefit' => 'Pertanyaan yang sama tidak perlu dijawab berulang, dan pesan di luar jam kerja mendapat balasan sesuai pengaturan jam layanan.',
        ],
        [
            'name' => 'Pembacaan dan pengelompokan dokumen',
            'example' => null,
            'task' => 'Membaca dokumen yang masuk, misalnya invoice, lalu mengelompokkannya.',
            'flow' => 'Dokumen yang masuk dibaca dan dikelompokkan, lalu hasilnya diperiksa staf sebelum dipakai.',
            'people' => 'Hasil bacaan tetap diperiksa orang sebelum dipakai. AI membantu pekerjaan membaca, bukan memutuskan.',
            'connects' => 'Sambungan ke sistem pencatatan yang Anda pakai tidak selalu bisa dilakukan. Kelayakannya diverifikasi per proyek sebelum pengerjaan.',
            'benefit' => 'Dokumen tidak perlu dibaca dan dikelompokkan satu per satu.',
        ],
        [
            'name' => 'Asisten pengetahuan dan pelatihan internal',
            'example' => 'pelatihan-karyawan-ai',
            'task' => 'Menjawab pertanyaan karyawan dari SOP, panduan produk, dan aturan kerja perusahaan, serta menyusun draf soal latihan dari materi itu.',
            'flow' => 'Admin memasukkan materi. Karyawan membaca modul dan bertanya ke asisten. Atasan melihat siapa yang sudah selesai dan bagian yang masih sulit.',
            'people' => 'Jawaban disertai dokumen asalnya agar bisa dicek. Bila jawabannya tidak ada di materi, asisten mengatakannya. Pengajar memeriksa, mengubah, atau menghapus soal sebelum dipakai.',
            'connects' => 'Materi yang Anda unggah. Hak akses diatur per pengguna, dan layanan AI yang dipakai serta data yang dikirim kepadanya disepakati tertulis sebelum pengerjaan.',
            'benefit' => 'Karyawan baru tidak perlu diajari berulang oleh rekan kerja, dan isi pengajarannya sama untuk semua.',
        ],
        [
            'name' => 'Draf konten pemasaran',
            'example' => 'pabrik-konten-ai',
            'task' => 'Menyusun draf keterangan produk, unggahan media sosial, email, atau artikel, mengikuti gaya penulisan perusahaan.',
            'flow' => 'Tim memasukkan data produk dan aturan gaya. Pengguna memilih jenis konten, AI menyusun draf, lalu penanggung jawab menyunting dan menyetujuinya.',
            'people' => 'Draf menunggu sampai diperiksa, dan hanya draf yang disetujui yang bisa dijadwalkan. Fakta, harga, dan janji kepada pelanggan harus diperiksa orang sebelum tayang.',
            'connects' => 'Kalender konten. Tayang otomatis ke media sosial bergantung pada izin layanan tujuan; sebagian hanya bisa disalin manual.',
            'benefit' => 'Tim tidak kehabisan waktu menulis keterangan dan unggahan, dengan gaya bahasa yang lebih konsisten.',
        ],
    ];

    $before = [
        ['title' => 'AI tidak selalu benar', 'text' => 'Karena itu hasilnya diperiksa orang, dan jawaban dari materi internal disertai dokumen asalnya agar bisa dicek.'],
        ['title' => 'Ada biaya layanan AI di luar biaya pembuatan', 'text' => 'Layanan AI dan WhatsApp umumnya menagih sesuai pemakaian, terpisah dari biaya pembuatan. Perkiraannya dibahas saat perancangan, sebelum Anda memutuskan.'],
        ['title' => 'Data dan akses diatur tertulis', 'text' => 'Hak akses diatur per pengguna. Layanan AI yang dipakai dan data apa yang dikirim kepadanya disepakati secara tertulis sebelum pengerjaan.'],
    ];

    $faqs = [
        ['question' => 'Apakah AI bisa menggantikan staf?', 'answer' => 'AI membantu pekerjaan berulang seperti menjawab pertanyaan umum dan membaca dokumen. Hasilnya tetap perlu diperiksa orang, dan kami mengatur kapan sebuah pertanyaan diteruskan ke staf.'],
        ['question' => 'Apakah jawaban AI selalu benar?', 'answer' => 'Tidak selalu. Karena itu hasilnya diperiksa orang, dan jawaban dari materi internal disertai dokumen asalnya agar bisa dicek.'],
        ['question' => 'Apakah ada biaya selain pembuatan?', 'answer' => 'Bisa ada. Penyedia layanan AI dan WhatsApp dapat mengenakan biaya sesuai pemakaian, terpisah dari biaya pembuatan. Mana yang berlaku dijelaskan sejak awal.'],
        ['question' => 'Apakah chatbot bisa memakai nomor WhatsApp yang sekarang?', 'answer' => 'Chatbot memerlukan akses resmi WhatsApp Business Platform. Syarat nomor yang berlaku diperiksa dulu sebelum pengerjaan.'],
        ['question' => 'Bisakah AI disambungkan dengan sistem yang sudah kami pakai?', 'answer' => 'Belum tentu. Kelayakan sambungan ke sistem yang Anda pakai diverifikasi per proyek, sebelum Anda memutuskan.'],
    ];

    $title = 'Integrasi AI untuk Bisnis: Chatbot dan Dokumen';
    $description = 'Solusi AI untuk bisnis: asisten WhatsApp, pembacaan dokumen, dan asisten internal yang diperiksa staf. Jelas tugas, batas, dan biayanya.';

    $serviceJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Solusi AI dan Integrasi untuk Bisnis',
        'serviceType' => 'AI solutions and integration',
        'description' => $description,
        'url' => url('/solusi-ai'),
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
    :seo-title="$title"
    :seo-description="$description"
    :seo-json-ld="[$serviceJsonLd, $faqJsonLd]"
>
    <section class="corp-hero relative overflow-hidden pt-24 md:pt-28 pb-10 md:pb-14 border-b border-white/10">
        <div class="relative max-w-[1320px] mx-auto px-4 md:px-8">
            <x-public.breadcrumbs :items="$breadcrumbItems" variant="space" />
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7">
                    <p data-reveal-load class="font-mono text-[11px] uppercase tracking-[0.14em] text-brand-300 mb-6">Solusi AI untuk Bisnis</p>
                    <h1 data-reveal-load class="font-display font-bold text-[2.15rem] sm:text-5xl xl:text-[3.75rem] leading-[1.08] text-white mb-6 [text-wrap:balance]">AI untuk Pekerjaan Berulang. Keputusan Tetap di Tangan Staf Anda.</h1>
                    <p data-reveal-load style="--d: 120ms" class="text-lg text-white/70 leading-relaxed max-w-2xl mb-9">Asisten AI menjawab pertanyaan yang sama, membaca dokumen yang masuk, dan menjawab dari materi perusahaan Anda. Hasilnya diperiksa orang, dan hal yang butuh keputusan diteruskan ke staf.</p>
                    <div data-reveal-load style="--d: 200ms" class="flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        <a href="{{ $consultUrl }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill">Konsultasikan Solusi AI Anda <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
                        <a href="#solusi" class="btn-space btn-space--lg btn-space--glass">Lihat Cara Kerjanya <span class="btn-space__arrow" aria-hidden="true">&darr;</span></a>
                    </div>
                </div>

                <aside data-reveal-load style="--d: 160ms" class="lg:col-span-5 corp-ledger" aria-label="Pekerjaan yang dibantu AI">
                    <p class="border-b border-white/15 pb-3 mb-1 font-mono text-[11px] uppercase tracking-[0.14em] text-white/60">Pekerjaan yang dibantu AI</p>
                    <ul>
                        @foreach ($solutions as $solution)
                            <li class="py-3 border-b border-white/10">
                                <span class="block font-display font-bold text-white">{{ $solution['name'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    <section id="batas" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16">
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white border-t-2 border-brand-400 pt-4 mb-8 max-w-3xl">Apa yang Dikerjakan AI, dan Apa yang Tetap Dikerjakan Orang</h2>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-10 gap-y-8">
            <div class="lg:col-span-6">
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-brand-300 mb-4">AI membantu</p>
                <ul class="text-white/80 space-y-3">
                    @foreach ($helps as $item)
                        <li class="flex items-start gap-3"><span class="w-3 h-px bg-brand-400 shrink-0 mt-[0.8rem]" aria-hidden="true"></span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-6">
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-white/60 mb-4">Tetap dikerjakan orang</p>
                <ul class="text-white/80 space-y-3">
                    @foreach ($people as $item)
                        <li class="flex items-start gap-3"><span class="w-3 h-px bg-white/40 shrink-0 mt-[0.8rem]" aria-hidden="true"></span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <p class="mt-8 text-white/70 max-w-3xl leading-relaxed">AI bisa keliru. Karena itu rancangan kami menyediakan tempat bagi orang untuk memeriksa hasilnya, dan tidak menjanjikan AI bekerja sendiri tanpa pengawasan.</p>
    </section>

    <section id="solusi" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white border-t-2 border-brand-400 pt-4 mb-3 max-w-3xl">Empat Cara AI Membantu Pekerjaan Anda</h2>
        <p class="text-white/70 mb-10 max-w-3xl">Contoh konsep dengan data ilustrasi, bukan proyek klien. Isinya disesuaikan setelah proses kerja Anda dipetakan.</p>

        @foreach ($solutions as $solution)
            <article data-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-x-10 gap-y-6 border-t border-white/15 py-8 md:py-10">
                <div class="lg:col-span-4">
                    <p class="font-mono text-xs text-brand-400 mb-2" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                    <h3 class="font-display font-bold text-2xl text-white tracking-tight mb-4">{{ $solution['name'] }}</h3>
                    @if ($solution['example'] && isset($examples[$solution['example']]))
                        <a href="{{ route('software-examples.show', $examples[$solution['example']]) }}" class="text-brand-300 hover:text-brand-200 font-mono text-xs uppercase tracking-[0.14em] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded">Lihat contoh konsepnya &rarr;</a>
                    @endif
                </div>
                <dl class="lg:col-span-8 space-y-5">
                    @foreach ($labels as $key => $label)
                        <div class="grid grid-cols-1 sm:grid-cols-[9rem_1fr] gap-x-6 gap-y-1">
                            <dt class="font-mono text-xs uppercase tracking-[0.14em] text-white/60 pt-1">{{ $label }}</dt>
                            <dd class="text-white/80 leading-relaxed">{{ $solution[$key] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </article>
        @endforeach
    </section>

    <section id="biaya" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white border-t-2 border-brand-400 pt-4 mb-8 max-w-3xl">Tiga Hal yang Kami Jelaskan Sejak Awal</h2>
        <ol class="border-t border-white/15">
            @foreach ($before as $item)
                <li data-reveal class="grid grid-cols-1 md:grid-cols-[3rem_1fr_1.4fr] gap-x-6 gap-y-2 border-b border-white/15 py-6">
                    <span class="font-mono text-xs text-brand-400 pt-1" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="font-display font-bold text-xl text-white tracking-tight">{{ $item['title'] }}</h3>
                    <p class="text-white/80 leading-relaxed">{{ $item['text'] }}</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-8 text-white/70 max-w-3xl leading-relaxed">Biaya pengerjaan mengikuti ruang lingkup, jadi dibahas setelah konsultasi. Pembayaran: DP 50% untuk memulai pengerjaan, sisanya dilunasi setelah selesai dan siap dipakai. Untuk sistem yang lebih luas, lihat <a href="/jasa-software-custom" class="text-brand-300 underline underline-offset-4 hover:text-brand-200">jasa pembuatan software custom</a>, atau pelajari <a href="{{ \Illuminate\Support\Facades\Route::has('software-examples') ? route('software-examples') : '/jasa-software-custom' }}" class="text-brand-300 underline underline-offset-4 hover:text-brand-200">contoh sistem</a>.</p>
    </section>

    <section id="faq" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white border-t-2 border-brand-400 pt-4 mb-8 max-w-3xl">Pertanyaan tentang Solusi AI</h2>
        <div class="border-t border-white/15">
            @foreach ($faqs as $faq)
                <div class="grid grid-cols-1 md:grid-cols-[1fr_1.4fr] gap-x-10 gap-y-2 border-b border-white/15 py-6">
                    <h3 class="font-display font-bold text-lg text-white tracking-tight">{{ $faq['question'] }}</h3>
                    <p class="text-white/80 leading-relaxed">{{ $faq['answer'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <x-public.offer-band :message="\App\Support\WhatsApp::AI" />

    <x-public.contact-cta
        eyebrow="Mulai dari Diskusi"
        button="Konsultasikan Solusi AI Anda"
        title="Ada Pekerjaan Berulang yang Ingin Dibantu AI?"
        description="Ceritakan pekerjaan yang ingin dibantu. Kami akan membantu menilai apakah AI memang cocok, dan di bagian mana staf tetap perlu memeriksa."
        :message="\App\Support\WhatsApp::AI"
    />
</x-layouts.public>
