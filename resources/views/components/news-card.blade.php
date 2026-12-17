@props([
    'post',
])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col transition duration-150 hover:border-primary">
    <a href="{{ route('news.show', $post['slug']) }}" class="block h-44 bg-primary-container text-on-primary-container relative overflow-hidden">
        @if (!empty($post['image_url']))
            <img src="{{ $post['image_url'] }}" alt="{{ $post['title'] }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <div class="absolute inset-0 opacity-20" aria-hidden="true">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 400 180" preserveAspectRatio="none">
                    <circle cx="340" cy="30" r="90" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="60" cy="160" r="70" stroke="#F6BE2C" stroke-width="1.5" />
                </svg>
            </div>
            <div class="relative z-10 h-full flex flex-col items-center justify-center p-5 text-center">
                <svg class="w-10 h-10 text-accent mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span class="text-label-md text-on-primary-container">{{ $post['visual_label'] ?? 'Berita Kampus' }}</span>
            </div>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-badge variant="status">{{ $post['category'] }}</x-badge>
            <time class="text-label-md text-on-surface-variant tabular-nums">{{ $post['published_at'] }}</time>
        </div>

        <h3 class="mt-3 text-title-lg text-on-surface group-hover:text-primary transition-colors duration-150">
            <a href="{{ route('news.show', $post['slug']) }}" class="focus:outline-none">
                {{ $post['title'] }}
            </a>
        </h3>

        <p class="mt-2 text-body-md text-on-surface-variant flex-1">
            {{ $post['summary'] }}
        </p>

        <div class="mt-4 pt-3 border-t border-outline-variant/70">
            <a
                href="{{ route('news.show', $post['slug']) }}"
                class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:text-primary-container transition-colors duration-150"
            >
                <span>Baca Selengkapnya</span>
                <svg class="w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
</article>
