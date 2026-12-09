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
            ['title' => 'Dicari, tapi tidak ketemu', 'text' => 'Calon klien memeriksa dulu sebelum menghubungi.', 'icon' => 'M21 21l-4.3-4.3M11 18a7 7 0 100-14 7 7 0 000 14z'],
            ['title' => 'Profil masih file lama', 'text' => 'Dikirim ulang lewat chat, isinya sudah tertinggal.', 'icon' => 'M7 3h7l5 5v13H7zM14 3v5h5'],
            ['title' => 'Pertanyaan sama, dijawab berulang', 'text' => 'Layanan dan cara pesan dijelaskan satu per satu.', 'icon' => 'M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z'],
        ],
        'bisnis' => [
            ['title' => 'Diketik ulang tiap hari', 'text' => 'Pesanan, laporan, dan tagihan disalin dari satu tempat ke tempat lain.', 'icon' => 'M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01'],
            ['title' => 'Data di banyak tempat', 'text' => 'Angkanya beda, dicocokkan manual.', 'icon' => 'M12 3c4.4 0 8 1.3 8 3s-3.6 3-8 3-8-1.3-8-3 3.6-3 8-3zM4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6'],
            ['title' => 'Chat masuk, tindak lanjut hilang', 'text' => 'Tidak ada yang tahu siapa yang harus membalas.', 'icon' => 'M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z'],
        ],
    ];
    $painHeadings = [
        'website' => 'Di Mana Calon Klien Berhenti?',
        'bisnis' => 'Di Mana Waktu Tim Terbuang?',
    ];
    // Pages with their own terms (the website page) pass three points of their own.
    $reassurances = $points ?? [
        'Dikerjakan bertahap, tiap tahap bisa Anda periksa',
        'Kepemilikan kode, data, dan akses ditulis di kontrak',
        'Biaya server dan layanan langganan disebut di awal',
    ];
@endphp

<section {{ $attributes->merge(['class' => 'max-w-[1320px] mx-auto px-4 md:px-8 py-12 md:py-16']) }}>
    @if (in_array($pains, ['bisnis', 'website'], true))
        <h2 data-reveal class="font-display font-bold text-2xl md:text-3xl text-white mb-6 [text-wrap:balance]">{{ $painHeadings[$pains] }}</h2>
        @php $painSpan = ['md:col-span-5 md:row-span-2 bento-arch', 'md:col-span-7 bento-leaf', 'md:col-span-7 bento-leaf-r']; @endphp
        <ul class="grid grid-cols-1 md:grid-cols-12 gap-2.5 mb-10">
            @foreach ($painSets[$pains] as $pain)
                <li data-reveal class="bento-card {{ $painSpan[$loop->index % 3] }} {{ $loop->first ? 'bento-card--accent' : '' }} p-6 md:p-7">
                    <span class="rc-head"><svg class="rc-tile" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $pain['icon'] }}"/></svg><span class="rc-chip"><i></i>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></span>
                    @if ($loop->index % 3 === 0)<x-public.rc-art type="scatter" />@endif
                    <p class="font-display font-bold text-lg leading-snug text-white mb-2">{{ $pain['title'] }}</p>
                    <p class="text-sm text-white/70 leading-relaxed">{{ $pain['text'] }}</p>
                </li>
            @endforeach
        </ul>
    @endif

    @if ($offer)
        <div data-reveal class="rounded-sm border border-brand-400/60 bg-brand-400/15 p-6 md:p-8 flex flex-col lg:flex-row lg:items-center gap-5 lg:gap-10">
            <div class="flex-1">
                <h2 class="font-display font-bold text-2xl md:text-3xl text-white mb-2">Konsultasi Awal Gratis, Tanpa Kewajiban</h2>
                <p class="text-white/80 leading-relaxed">Ceritakan proses kerja Anda sekitar 30 menit. Tidak cocok, tidak ada kewajiban apa pun.</p>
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
