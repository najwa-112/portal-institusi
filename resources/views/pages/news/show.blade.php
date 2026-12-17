@extends('layouts.app')

@section('title', $post['title'])

@section('content')
    <section class="bg-primary text-on-primary border-b-4 border-accent">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6 py-8 md:py-10">
            <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-body-sm text-on-primary-container">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-accent transition-colors duration-150">Berita</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent font-semibold truncate max-w-xs sm:max-w-md">{{ $post['title'] }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2 mb-3">
                <x-badge variant="accent">{{ $post['type'] }}</x-badge>
                <x-badge variant="primary">{{ $post['category'] }}</x-badge>
            </div>

            <h1 class="text-display-md text-on-primary max-w-4xl">
                {{ $post['title'] }}
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-body-sm text-on-primary-container">
                <span class="inline-flex items-center gap-1.5 tabular-nums">
                    <svg class="w-4 h-4 text-accent" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $post['published_at'] }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-accent" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 8a3 3 0 100-6 3 3 0 000 6zM3.465 14.493a1.23 1.23 0 00.41 1.412A9.957 9.957 0 0010 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 00-13.074.003z" />
                    </svg>
                    <span>{{ $post['author'] }}</span>
                </span>
            </div>
        </div>
    </section>

    <article class="py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <div class="max-w-4xl mx-auto bg-surface-container-lowest border border-outline-variant rounded-md p-6 md:p-8">
                <div class="h-56 sm:h-72 rounded-md bg-primary-container text-on-primary-container flex flex-col items-center justify-center p-6 text-center mb-8 overflow-hidden relative">
                    @if (!empty($post['image_url']))
                        <img src="{{ $post['image_url'] }}" alt="{{ $post['title'] }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <svg class="w-12 h-12 text-accent mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                        </svg>
                        <p class="text-title-sm text-on-primary">{{ $post['visual_label'] }}</p>
                    @endif
                </div>

                <div class="space-y-5 text-body-lg text-on-surface leading-relaxed">
                    @foreach ($post['content'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 pt-6 border-t border-outline-variant flex flex-wrap items-center justify-between gap-4">
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex items-center gap-2 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-label-lg text-primary hover:bg-surface-container-low hover:border-primary transition-colors duration-150"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                        </svg>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                </div>
            </div>
        </div>
    </article>

    <section class="bg-surface-container-low py-12 md:py-16 border-t border-outline-variant/60">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Baca Juga"
                title="Berita & Pengumuman Lainnya"
                :actionUrl="route('news.index')"
                actionLabel="Semua Berita"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($relatedPosts as $related)
                    <x-news-card :post="$related" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
