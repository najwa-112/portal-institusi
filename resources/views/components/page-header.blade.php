@props([
    'title',
    'description' => null,
    'breadcrumb' => null,
])

<section class="bg-primary text-on-primary border-b-4 border-accent">
    <div class="max-w-[1280px] mx-auto px-4 md:px-6 py-10 md:py-12">
        <nav aria-label="Breadcrumb" class="mb-3 flex flex-wrap items-center gap-2 text-body-sm text-on-primary-container">
            <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-accent font-semibold">{{ $breadcrumb ?? $title }}</span>
        </nav>

        <h1 class="text-display-md text-on-primary">{{ $title }}</h1>

        @if ($description)
            <p class="mt-3 max-w-3xl text-body-lg text-on-primary-container">
                {{ $description }}
            </p>
        @endif
    </div>
</section>
