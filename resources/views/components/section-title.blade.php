@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'actionUrl' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-8']) }}>
    <div>
        <div class="w-12 h-1 bg-accent rounded-full mb-3"></div>
        @if ($eyebrow)
            <p class="text-label-md uppercase tracking-wider text-tertiary mb-1">{{ $eyebrow }}</p>
        @endif
        <h2 class="text-headline-md md:text-headline-lg text-primary">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($actionUrl && $actionLabel)
        <div class="shrink-0">
            <a
                href="{{ $actionUrl }}"
                class="inline-flex items-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-label-lg text-primary hover:bg-surface-container-low hover:border-primary transition-colors duration-150 focus:outline-2 focus:outline-primary"
            >
                <span>{{ $actionLabel }}</span>
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    @endif
</div>
