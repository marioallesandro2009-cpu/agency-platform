{{--
    The shared sales block: optional pains, the low-risk first step, and three
    reassurances. One primary action on purpose, so every page asks the same thing.
--}}
@props([
    'pains' => null,
    'offer' => true,
    'topic' => null,
    'message' => null,
    'points' => null,
])

@php
    $painSets = [
        'website' => [
            ['title' => 'Calon klien mencari, yang muncul bukan Anda', 'text' => 'Mereka memeriksa dulu sebelum menghubungi.', 'impact' => 'Peluang bisa lewat tanpa Anda tahu ada yang berminat.'],
            ['title' => 'Profil perusahaan masih berupa file lama', 'text' => 'Dikirim ulang lewat chat, isinya sudah tertinggal.', 'impact' => 'Calon klien menilai perusahaan dari informasi yang sudah usang.'],
            ['title' => 'Pertanyaan yang sama dijawab berulang', 'text' => 'Layanan, wilayah, dan cara pesan dijelaskan satu per satu.', 'impact' => 'Waktu staf terpakai untuk hal yang sama setiap hari.'],
        ],
        'bisnis' => [
            ['title' => 'Pekerjaan yang sama diketik ulang setiap hari', 'text' => 'Pesanan, laporan, dan tagihan disalin dari satu tempat ke tempat lain.', 'impact' => 'Waktu tim habis untuk menyalin, dan salah ketik ikut tersalin.'],
            ['title' => 'Data dicatat di banyak tempat', 'text' => 'Angkanya berbeda, lalu dicocokkan manual.', 'impact' => 'Rapat dibuka dengan berdebat soal angka mana yang benar.'],
            ['title' => 'Chat masuk, tindak lanjutnya hilang', 'text' => 'Tidak ada yang tahu siapa yang harus membalas.', 'impact' => 'Pelanggan menunggu dan peluang penjualan terlewat.'],
        ],
    ];
    $painHeadings = [
        'website' => 'Di Mana Calon Klien Berhenti?',
        'bisnis' => 'Di Mana Waktu Tim Anda Terbuang?',
    ];
    // Pages with their own terms (the website page) pass three points of their own.
    $reassurances = $points ?? [
        'Dikerjakan bertahap, tiap tahap bisa Anda periksa',
        'Kepemilikan kode, data, dan akses ditulis di kontrak',
        'Biaya server dan layanan langganan disebut di awal',
    ];
@endphp

<section {{ $attributes->merge(['class' => 'max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16']) }}>
    @if ($pains)
        <h2 data-reveal class="font-display font-bold text-2xl md:text-3xl text-white mb-6 [text-wrap:balance]">{{ $painHeadings[$pains] }}</h2>
        <ol class="border-t border-white/15 mb-10">
            @foreach ($painSets[$pains] as $pain)
                <li data-reveal class="grid grid-cols-1 md:grid-cols-12 gap-x-8 gap-y-2 py-5 border-b border-white/15">
                    <span class="md:col-span-1 font-mono text-xs text-brand-400 pt-1" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="md:col-span-5">
                        <p class="font-display font-bold text-lg leading-snug text-white mb-1">{{ $pain['title'] }}</p>
                        <p class="text-sm text-white/75 leading-relaxed">{{ $pain['text'] }}</p>
                    </div>
                    <p class="md:col-span-6 text-white/85 leading-relaxed md:pt-0.5"><span class="block font-mono text-xs uppercase tracking-[0.14em] text-white/60 mb-1">Akibatnya</span>{{ $pain['impact'] }}</p>
                </li>
            @endforeach
        </ol>
    @endif

    @if ($offer)
        <div data-reveal class="rounded-sm border border-brand-400/60 bg-brand-400/15 p-6 md:p-8 flex flex-col lg:flex-row lg:items-center gap-5 lg:gap-10">
            <div class="flex-1">
                <h2 class="font-display font-bold text-2xl md:text-3xl text-white mb-2">Konsultasi Awal Gratis, Tanpa Kewajiban</h2>
                <p class="text-white/80 leading-relaxed">Ceritakan proses kerja Anda sekitar 30 menit. Siapkan gambaran pekerjaan yang ingin dirapikan dan alat yang dipakai sekarang. Kami bantu menilai solusi yang cocok. Tidak cocok, tidak ada kewajiban apa pun.</p>
            </div>
            <a href="{{ \App\Support\WhatsApp::url($message ?? ($topic ? "Halo, saya mau mendiskusikan kebutuhan {$topic}." : null)) }}" target="_blank" rel="noopener" class="btn-space btn-space--lg btn-space--pill shrink-0">Diskusikan Kebutuhan Anda <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
    @endif

    @if (count($reassurances))
    <ul class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-px bg-white/15 border border-white/15 text-sm text-white/80">
        @foreach ($reassurances as $reassurance)
            <li class="bg-space-void p-4">{{ $reassurance }}</li>
        @endforeach
    </ul>
    @endif
</section>
