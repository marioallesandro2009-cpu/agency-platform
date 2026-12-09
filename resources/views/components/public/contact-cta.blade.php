{{--
    Closing "talk to us" block. It used to hold a lead form; now one button
    opens a WhatsApp chat with the topic already written.
--}}
@props([
    'eyebrow' => 'Mulai Sekarang',
    'title' => 'Mau Membahas Kebutuhan Anda?',
    'description' => '',
    'serviceInterested' => null,
    'button' => 'Diskusikan Kebutuhan Anda',
    'message' => null,
])

<section class="contact-cta relative pb-24 md:pb-32 overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-4 md:px-8 relative">
        <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-space-deep/70 px-6 py-12 md:px-14 md:py-16 text-center">
            <div class="absolute inset-0 bg-glow-drift pointer-events-none" aria-hidden="true"></div>
            <p class="relative font-mono text-xs uppercase tracking-[0.2em] text-brand-400 mb-5">{{ $eyebrow }}</p>
            <h2 data-reveal class="relative font-display font-semibold text-3xl md:text-5xl leading-[1.05] tracking-tight text-white mb-5 [text-wrap:balance]">{{ $title }}</h2>
            @if ($description)
                <p class="relative text-white/70 max-w-2xl mx-auto mb-8">{{ $description }}</p>
            @endif
            <a href="{{ \App\Support\WhatsApp::url($message ?? ($serviceInterested ? "Halo, saya mau mendiskusikan kebutuhan {$serviceInterested}." : null)) }}" target="_blank" rel="noopener" class="relative btn-space btn-space--lg btn-space--pill">{{ $button }} <span class="btn-space__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
</section>
