@php
    $seoTitle = $activeCategory ? 'Kategori: ' . $activeCategory->name : 'Blog & Artikel';
    $brand = $settings['general']['website_name'] ?? '';
    $seoDescription = $activeCategory
        ? trim("Artikel {$activeCategory->name} dari {$brand}. " . $activeCategory->description)
        : "Blog {$brand}: artikel seputar pembuatan website, software custom, dan strategi digital perusahaan.";
    $crumbs = $activeCategory
        ? [['label' => 'Home', 'href' => '/'], ['label' => 'Blog', 'href' => '/blog'], ['label' => $activeCategory->name]]
        : [['label' => 'Home', 'href' => '/'], ['label' => 'Blog']];
    $pageTitle = $activeCategory ? 'Kategori: ' . $activeCategory->name : 'Artikel & Insight';

    $formatDate = fn ($date) => $date ? \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d F Y') : '';

    // Newest post gets the wide "featured" slot; the rest go in the grid.
    $featured = $posts->first();
    $rest = $posts->slice(1);
@endphp

<x-layouts.public theme="space" :accent="$activeCategory?->slug === 'custom-software' ? 'blue' : null" :seo-title="$seoTitle" :seo-description="$seoDescription">
    <x-public.space-page-header
        :breadcrumb-items="$crumbs"
        eyebrow="Blog"
        code="LOG"
        :title="$pageTitle"
        subtitle="Artikel dan insight seputar pembuatan website, software custom, dan strategi digital perusahaan."
    />

    <section class="max-w-[1440px] mx-auto px-4 md:px-8 py-10 md:py-14">
        <nav class="flex flex-wrap items-center gap-2 mb-8" aria-label="Kategori artikel">
            <span class="hidden sm:inline font-mono text-[10px] uppercase tracking-[0.25em] text-white/40 mr-3">Filter &rarr;</span>
            <a href="/blog" @if (!$activeCategory) aria-current="page" @endif class="space-tab px-5 py-2.5 rounded-full font-mono text-[11px] uppercase tracking-[0.15em]">
                Semua
            </a>
            @foreach ($categories as $cat)
                @php $isActive = $activeCategory?->id === $cat->id; @endphp
                <a href="/blog/category/{{ $cat->slug }}" @if ($isActive) aria-current="page" @endif class="space-tab px-5 py-2.5 rounded-full font-mono text-[11px] uppercase tracking-[0.15em]">
                    {{ $cat->name }}
                </a>
            @endforeach
        </nav>

        @if ($posts->isEmpty())
            <div class="rounded-2xl border border-dashed border-white/15 text-center py-20 px-6">
                @if ($mascots['empty_state_blog']['image_path'] ?? null)
                    <img src="{{ \App\Support\Img::url($mascots['empty_state_blog']['image_path'], 320) }}" alt="{{ $mascots['empty_state_blog']['alt_text'] ?? '' }}" width="128" height="128" loading="lazy" class="w-32 h-32 mx-auto mb-6 object-contain">
                @endif
                <p class="font-mono text-[11px] uppercase tracking-[0.2em] text-white/45">Belum ada artikel di kategori ini.</p>
            </div>
        @endif

        @if ($featured)
            {{-- Featured: newest post, wide card --}}
            <article data-reveal class="group">
                <a href="/blog/{{ $featured->slug }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center border border-white/15 bg-space-deep/50 p-4 md:p-6 transition-colors hover:border-brand-400/40">
                    <div class="lg:col-span-7">
                        <div class="hud-frame relative p-2">
                            <div class="aspect-[16/9] rounded-lg overflow-hidden bg-space-panel">
                                @if ($featured->featured_image)
                                    <img src="{{ \App\Support\Img::url($featured->featured_image, 960) }}" srcset="{{ \App\Support\Img::srcset($featured->featured_image, [480, 960, 1280, 1600]) }}" sizes="(min-width: 1024px) 55vw, 100vw" alt="{{ $featured->featured_image_alt ?: $featured->title }}" width="800" height="450" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full bg-grid-subtle flex items-center justify-center font-mono text-[10px] uppercase tracking-[0.25em] text-white/35" aria-hidden="true">LOG-001</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-5 lg:pr-6">
                        <div class="flex flex-wrap items-center gap-3 font-mono text-[10px] uppercase tracking-[0.2em] text-white/45 mb-5">
                            <span class="bg-brand-400 text-space-void px-2.5 py-1 rounded-full">Terbaru</span>
                            @if ($featured->category)
                                <span class="text-brand-400">{{ $featured->category->name }}</span>
                            @endif
                        </div>
                        <h2 class="font-display font-semibold text-2xl md:text-4xl leading-[1.1] tracking-tight text-white mb-4 transition-colors group-hover:text-brand-300 [text-wrap:balance]">{{ $featured->title }}</h2>
                        <p class="text-white/55 leading-relaxed mb-6 line-clamp-3">{{ $featured->excerpt }}</p>
                        <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-white/40">
                            {{ $formatDate($featured->published_at) }} &middot; {{ \App\Support\ReadingTime::minutes($featured->content) }} menit baca
                        </p>
                    </div>
                </a>
            </article>
        @endif

        @if ($rest->isNotEmpty())
            {{--
                Asymmetric, tight layout: pairs of wide and narrow cards swap
                sides each row, and the second card of a pair sits a little
                lower. Images keep their own colours.
            --}}
            <div class="grid grid-cols-1 md:grid-cols-12 pl-px">
                @foreach ($rest->values() as $index => $post)
                    @php
                        $wide = ($index % 2 === 0) === (intdiv($index, 2) % 2 === 0);
                        $second = $index % 2 === 1;
                    @endphp
                    <article data-reveal class="group border border-white/15 -mt-px -ml-px bg-space-deep/50 transition-colors hover:bg-brand-400/5 {{ $wide ? 'md:col-span-7' : 'md:col-span-5' }}">
                        <a href="/blog/{{ $post->slug }}" class="block p-4 md:p-5 h-full">
                            <div class="relative {{ $wide ? 'aspect-[16/10]' : 'aspect-[4/3]' }} rounded-lg overflow-hidden bg-space-panel ring-1 ring-white/10 mb-4 transition-shadow group-hover:ring-brand-400/40">
                                @if ($post->featured_image)
                                    <img src="{{ \App\Support\Img::url($post->featured_image, 960) }}" srcset="{{ \App\Support\Img::srcset($post->featured_image, [480, 960, 1280, 1600]) }}" sizes="(min-width: 768px) {{ $wide ? '58vw' : '40vw' }}, 100vw" alt="{{ $post->featured_image_alt ?: $post->title }}" width="560" height="420" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-mono text-[10px] uppercase tracking-[0.25em] text-white/35 bg-[repeating-linear-gradient(135deg,transparent_0_14px,rgb(255_255_255/0.04)_14px_15px)]" aria-hidden="true">LOG-{{ str_pad($index + 2, 3, '0', STR_PAD_LEFT) }}</div>
                                @endif
                                <span class="absolute bottom-4 left-4 font-mono text-[10px] uppercase tracking-[0.18em] text-white bg-black/40 border border-white/15 px-3 py-1 rounded-full">{{ \App\Support\ReadingTime::minutes($post->content) }} menit</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 font-mono text-[10px] uppercase tracking-[0.18em] text-white/40 mb-3">
                                @if ($post->category)
                                    <span class="text-brand-400">{{ $post->category->name }}</span>
                                @endif
                                <span>{{ $formatDate($post->published_at) }}</span>
                            </div>
                            <h2 class="font-display font-semibold {{ $wide ? 'text-xl md:text-3xl' : 'text-xl md:text-2xl' }} leading-snug tracking-tight text-white mb-3 transition-colors group-hover:text-brand-300 [text-wrap:balance]">{{ $post->title }}</h2>
                            <p class="text-sm text-white/50 line-clamp-2 leading-relaxed">{{ $post->excerpt }}</p>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.public>
