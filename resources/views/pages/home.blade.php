@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Slider (Alpine.js) --}}
    <section
        x-data="heroSlider({{ count($heroSlides) }})"
        @mouseenter="stopAutoplay()"
        @mouseleave="startAutoplay()"
        class="bg-primary text-on-primary border-b-4 border-accent"
        aria-label="Sorotan Utama"
    >
        <div class="max-w-[1280px] mx-auto px-4 md:px-6 py-12 md:py-16">
            <div class="relative">
                @foreach ($heroSlides as $index => $slide)
                    <div
                        x-show="active === {{ $index }}"
                        @if ($index > 0) x-cloak @endif
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center"
                    >
                        <div class="lg:col-span-7 space-y-5">
                            <x-badge variant="accent">{{ $slide['badge'] }}</x-badge>

                            <h1 class="text-display-lg text-on-primary">
                                {{ $slide['title'] }}
                            </h1>

                            <p class="text-body-lg text-on-primary-container max-w-2xl">
                                {{ $slide['subtitle'] }}
                            </p>

                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                <a
                                    href="{{ $slide['cta_url'] }}"
                                    class="inline-flex items-center gap-2 rounded-[8px] bg-accent text-on-accent px-5 py-2.5 text-label-lg hover:bg-tertiary-container transition-colors duration-150 focus:outline-2 focus:outline-accent"
                                >
                                    <span>{{ $slide['cta_label'] }}</span>
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                    </svg>
                                </a>

                                <a
                                    href="{{ $slide['secondary_url'] }}"
                                    class="inline-flex items-center gap-2 rounded-[8px] border border-on-primary-container/40 bg-primary-container/60 text-on-primary px-5 py-2.5 text-label-lg hover:bg-primary-container transition-colors duration-150 focus:outline-2 focus:outline-accent"
                                >
                                    <span>{{ $slide['secondary_label'] }}</span>
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-5">
                            <div class="h-60 md:h-72 rounded-lg bg-primary-container border border-on-primary-container/20 p-6 flex flex-col items-center justify-center text-center relative overflow-hidden">
                                @if (!empty($slide['image_url']))
                                    <img src="{{ $slide['image_url'] }}" alt="{{ $slide['title'] }}" class="absolute inset-0 w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-primary/35"></div>
                                @else
                                    <div class="absolute inset-0 opacity-20" aria-hidden="true">
                                        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 400 260" preserveAspectRatio="none">
                                            <circle cx="330" cy="40" r="100" stroke="#F6BE2C" stroke-width="1.5" />
                                            <circle cx="70" cy="220" r="85" stroke="currentColor" stroke-width="1.5" />
                                        </svg>
                                    </div>
                                    <div class="relative z-10 space-y-2">
                                        <div class="w-12 h-12 mx-auto rounded-full bg-accent/15 text-accent flex items-center justify-center">
                                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                            </svg>
                                        </div>
                                        <p class="text-title-sm text-on-primary">Sorotan Kampus</p>
                                        <p class="text-body-sm text-on-primary-container">Politeknik Negeri Banjarmasin</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Kontrol Navigasi Slider --}}
                @if (count($heroSlides) > 1)
                    <div class="mt-8 pt-6 border-t border-primary-container flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide">
                            @foreach ($heroSlides as $index => $slide)
                                <button
                                    type="button"
                                    @click="goTo({{ $index }})"
                                    :aria-selected="(active === {{ $index }}).toString()"
                                    aria-label="Slide {{ $index + 1 }}"
                                    :class="active === {{ $index }} ? 'w-8 bg-accent' : 'w-2.5 bg-on-primary-container/40 hover:bg-on-primary-container/70'"
                                    class="h-2.5 rounded-full transition-all duration-150 focus:outline-2 focus:outline-accent"
                                ></button>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="prev()"
                                aria-label="Slide sebelumnya"
                                class="w-10 h-10 rounded-[8px] border border-on-primary-container/30 bg-primary-container/50 text-on-primary flex items-center justify-center hover:bg-primary-container transition-colors duration-150 focus:outline-2 focus:outline-accent"
                            >
                                <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                @click="next()"
                                aria-label="Slide berikutnya"
                                class="w-10 h-10 rounded-[8px] border border-on-primary-container/30 bg-primary-container/50 text-on-primary flex items-center justify-center hover:bg-primary-container transition-colors duration-150 focus:outline-2 focus:outline-accent"
                            >
                                <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    <section class="bg-surface-container-low py-14 md:py-16 border-b border-outline-variant/60">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Sambutan Institusi"
                title="Sambutan Pimpinan"
                subtitle="Pesan penyambutan pimpinan Politeknik Negeri Banjarmasin."
            />

            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 md:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-center">
                <div class="lg:col-span-4">
                    <div class="aspect-[4/3] lg:aspect-square rounded-md bg-primary-container text-on-primary-container flex flex-col items-center justify-center p-6 text-center overflow-hidden relative">
                        @if (!empty($leaderGreeting['image_url']))
                            <img src="{{ $leaderGreeting['image_url'] }}" alt="{{ $leaderGreeting['name'] }}" class="absolute inset-0 w-full h-full object-cover">
                        @else
                            <svg class="w-16 h-16 text-accent mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <p class="text-title-sm text-on-primary">{{ $leaderGreeting['photo_label'] }}</p>
                            <p class="text-body-sm text-on-primary-container mt-1">Politeknik Negeri Banjarmasin</p>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-4">
                    <x-badge variant="status">{{ $leaderGreeting['badge'] }}</x-badge>

                    <blockquote class="font-display text-headline-sm md:text-headline-md text-primary leading-snug">
                        {{ $leaderGreeting['quote'] }}
                    </blockquote>

                    <p class="text-body-lg text-on-surface-variant">
                        {{ $leaderGreeting['message'] }}
                    </p>

                    <div class="pt-4 border-t border-outline-variant/70">
                        <p class="text-title-md text-on-surface">{{ $leaderGreeting['name'] }}</p>
                        <p class="text-body-sm text-on-surface-variant">{{ $leaderGreeting['role'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru --}}
    <section class="py-14 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Informasi Terkini"
                title="Berita Terbaru"
                subtitle="Informasi kegiatan akademik dan kemahasiswaan Politeknik Negeri Banjarmasin."
                :actionUrl="route('news.index')"
                actionLabel="Lihat Semua Berita"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($latestNews as $post)
                    <x-news-card :post="$post" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pengumuman --}}
    <section class="bg-surface-container-low py-14 md:py-16 border-y border-outline-variant/60">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Pemberitahuan Kampus"
                title="Pengumuman"
                subtitle="Pengumuman resmi untuk sivitas akademika dan masyarakat umum."
                :actionUrl="route('news.index')"
                actionLabel="Arsip Berita & Pengumuman"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($announcements as $announcement)
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-md flex flex-col overflow-hidden transition duration-150 hover:border-primary">
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <x-badge variant="warning">{{ $announcement['category'] }}</x-badge>
                                <time class="text-label-md text-on-surface-variant tabular-nums">{{ $announcement['published_at'] }}</time>
                            </div>

                            <h3 class="text-title-lg text-on-surface mb-2">
                                {{ $announcement['title'] }}
                            </h3>

                            <p class="text-body-md text-on-surface-variant flex-1">
                                {{ $announcement['summary'] }}
                            </p>
                        </div>

                        <div class="px-5 py-3.5 bg-surface-container-low/60 border-t border-outline-variant flex items-center justify-between">
                            <span class="text-body-sm text-on-surface-variant">{{ $announcement['author'] }}</span>
                            <a
                                href="{{ route('news.show', $announcement['slug']) }}"
                                class="inline-flex items-center gap-1.5 rounded-[8px] bg-primary text-on-primary px-3.5 py-2 text-label-md hover:bg-primary-container transition-colors duration-150"
                            >
                                <span>Lihat Detail</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="pt-14 md:pt-16 pb-4">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Suara Sivitas & Mitra"
                title="Testimoni"
                subtitle="Pengalaman dan pandangan dari mahasiswa, alumni, serta mitra."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($testimonials as $item)
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-5">
                        <div>
                            <div class="w-9 h-9 rounded-full bg-accent-container text-on-accent-container flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z" />
                                </svg>
                            </div>
                            <p class="text-body-md text-on-surface leading-relaxed">
                                {{ $item['quote'] }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-outline-variant/70">
                            <p class="text-title-sm text-primary">{{ $item['name'] }}</p>
                            <p class="text-body-sm text-on-surface-variant">{{ $item['role'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
