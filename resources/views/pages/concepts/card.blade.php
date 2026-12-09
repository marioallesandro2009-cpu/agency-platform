<a href="{{ route('software-examples.show', $example) }}" class="group flex flex-col overflow-hidden bg-space-deep transition-colors duration-300 hover:bg-brand-400/10 border border-white/15 -mt-px -ml-px {{ $span ?? '' }} {{ ($isTop ?? false) ? 'ring-1 ring-inset ring-brand-400' : '' }}">
    @if ($example->mockup)
        <div class="thumb" aria-hidden="true">
            @include('partials.public.mockups.screens.' . $example->mockup, ['thumb' => true])
        </div>
    @endif
    <div class="flex flex-1 flex-col p-5 md:p-6">
        @if ($isTop ?? false)
            <p class="self-start rounded-full bg-brand-400/15 px-3 py-1 text-xs font-semibold text-brand-300 mb-3">Nomor 1</p>
        @endif
        <h3 class="font-display font-bold text-xl leading-snug text-white mb-2">{{ $example->title }}</h3>
        <p class="text-white/70 leading-relaxed mb-5">{{ $example->card_summary }}</p>
        <span class="mt-auto text-sm font-semibold text-brand-300">Lihat layar dan fiturnya <span class="inline-block transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span></span>
    </div>
</a>
