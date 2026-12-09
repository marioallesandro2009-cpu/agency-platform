{{--
    AI inside Software Custom. AI is part of the software custom offer, not a
    separate service, so it lives on that page. Every statement already appears
    on the three AI concept pages: what AI does, where people stay in charge,
    what it connects to, and what it costs. Examples are concepts with
    illustrative data, not client work. Expects $no, $concepts and the
    corp-heading component from the software page.
--}}
@php
    $aiExplore = [
        'Chatbot untuk membantu menjawab pertanyaan pelanggan.',
        'Pemrosesan dan ekstraksi informasi dari dokumen.',
        'Analisis informasi untuk membantu pekerjaan operasional.',
        'Integrasi AI ke dalam aplikasi bisnis yang sudah ada.',
        'Otomatisasi alur kerja yang melibatkan pemrosesan informasi.',
    ];
    $aiHelps = [
        'Menjawab pertanyaan umum dari informasi yang Anda siapkan',
        'Membaca dan mengelompokkan dokumen yang masuk',
        'Menjawab pertanyaan karyawan dari materi internal',
        'Menyusun draf tulisan untuk diperiksa',
    ];
    $aiPeople = [
        'Memutuskan hal yang butuh pertimbangan dan menangani percakapan yang rumit',
        'Memeriksa hasil sebelum dipakai: fakta, harga, dan janji kepada pelanggan',
        'Menyetujui draf sebelum tayang',
        'Melengkapi jawaban dari pertanyaan yang belum terjawab',
    ];
    $aiLabels = [
        'task' => 'Tugas yang dibantu',
        'flow' => 'Cara kerjanya',
        'people' => 'Peran staf',
        'connects' => 'Tersambung ke',
        'benefit' => 'Manfaat praktis',
    ];
    $aiSolutions = [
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
    $aiBefore = [
        ['title' => 'AI tidak selalu benar', 'text' => 'Karena itu hasilnya diperiksa orang, dan jawaban dari materi internal disertai dokumen asalnya agar bisa dicek.'],
        ['title' => 'Ada biaya layanan AI di luar biaya pembuatan', 'text' => 'Layanan AI dan WhatsApp umumnya menagih sesuai pemakaian, terpisah dari biaya pembuatan. Perkiraannya dibahas saat perancangan, sebelum Anda memutuskan.'],
        ['title' => 'Data dan akses diatur tertulis', 'text' => 'Hak akses diatur per pengguna. Layanan AI yang dipakai dan data apa yang dikirim kepadanya disepakati secara tertulis sebelum pengerjaan.'],
    ];
@endphp

<section id="solusi-ai" class="scroll-mt-20 max-w-[1320px] mx-auto px-4 md:px-8 pb-12 md:pb-16">
    <x-public.corp-heading :index="$no['ai']" label="Integrasi AI" title="Sistem yang Lebih Cerdas dengan Integrasi AI.">
        <p data-reveal class="text-white/70 max-w-3xl mt-4">Tidak semua kebutuhan bisnis harus diselesaikan dengan AI. Namun, untuk pekerjaan tertentu, AI dapat menjadi bagian dari sistem yang membantu proses kerja menjadi lebih efisien.</p>
    </x-public.corp-heading>

    <div data-reveal class="mb-10 max-w-3xl">
        <p class="text-white/80 mb-4">Kami dapat mengeksplorasi penerapan AI seperti:</p>
        <ul class="text-white/80 space-y-3 mb-5">
            @foreach ($aiExplore as $item)
                <li class="flex items-start gap-3"><span class="w-3 h-px bg-brand-400 shrink-0 mt-[0.8rem]" aria-hidden="true"></span><span>{{ $item }}</span></li>
            @endforeach
        </ul>
        <p class="text-white/65 mb-6">Kesesuaian teknologi, integrasi, dan kebutuhan data akan dievaluasi berdasarkan proyek.</p>
        <a href="{{ \App\Support\WhatsApp::url(\App\Support\WhatsApp::AI) }}" target="_blank" rel="noopener" class="btn-space btn-space--pill">Diskusikan Kebutuhan AI Anda <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
    </div>

    <h3 data-reveal class="font-display font-bold text-xl md:text-2xl text-white mb-2">Contoh Penerapan AI dalam Aplikasi</h3>
    <p data-reveal class="text-white/65 max-w-3xl mb-6">Contoh konsep dengan data ilustrasi, bukan proyek klien. AI membantu pekerjaan berulang, sementara keputusan tetap di tangan staf Anda.</p>

    <div data-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-x-10 gap-y-8 mb-10">
        <div class="lg:col-span-6">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-brand-300 mb-4">AI membantu</p>
            <ul class="text-white/80 space-y-3">
                @foreach ($aiHelps as $item)
                    <li class="flex items-start gap-3"><span class="w-3 h-px bg-brand-400 shrink-0 mt-[0.8rem]" aria-hidden="true"></span><span>{{ $item }}</span></li>
                @endforeach
            </ul>
        </div>
        <div class="lg:col-span-6">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-white/60 mb-4">Tetap dikerjakan orang</p>
            <ul class="text-white/80 space-y-3">
                @foreach ($aiPeople as $item)
                    <li class="flex items-start gap-3"><span class="w-3 h-px bg-white/40 shrink-0 mt-[0.8rem]" aria-hidden="true"></span><span>{{ $item }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>

    @foreach ($aiSolutions as $solution)
        @php($concept = $solution['example'] ? $concepts->firstWhere('slug', $solution['example']) : null)
        <article data-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-x-10 gap-y-6 border-t border-white/15 py-8">
            <div class="lg:col-span-4">
                <p class="font-mono text-xs text-brand-400 mb-2" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                <h3 class="font-display font-bold text-xl md:text-2xl text-white tracking-tight mb-4">{{ $solution['name'] }}</h3>
                @if ($concept)
                    <a href="{{ route('software-examples.show', $concept) }}" class="text-brand-300 hover:text-brand-200 font-mono text-xs uppercase tracking-[0.14em] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded">Lihat contoh konsepnya &rarr;</a>
                @endif
            </div>
            <dl class="lg:col-span-8 space-y-5">
                @foreach ($aiLabels as $key => $label)
                    <div class="grid grid-cols-1 sm:grid-cols-[9rem_1fr] gap-x-6 gap-y-1">
                        <dt class="font-mono text-xs uppercase tracking-[0.14em] text-white/60 pt-1">{{ $label }}</dt>
                        <dd class="text-white/80 leading-relaxed">{{ $solution[$key] }}</dd>
                    </div>
                @endforeach
            </dl>
        </article>
    @endforeach

    <h3 data-reveal class="font-display font-bold text-xl md:text-2xl text-white border-t-2 border-brand-400 pt-4 mt-4 mb-6">Tiga Hal tentang AI yang Kami Jelaskan Sejak Awal</h3>
    <ol class="border-t border-white/15">
        @foreach ($aiBefore as $item)
            <li data-reveal class="grid grid-cols-1 md:grid-cols-[3rem_1fr_1.4fr] gap-x-6 gap-y-2 border-b border-white/15 py-6">
                <span class="font-mono text-xs text-brand-400 pt-1" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h4 class="font-display font-bold text-lg text-white tracking-tight">{{ $item['title'] }}</h4>
                <p class="text-white/80 leading-relaxed">{{ $item['text'] }}</p>
            </li>
        @endforeach
    </ol>
</section>
