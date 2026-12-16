@extends('layouts.app')

@section('title', 'Profil Kampus')

@section('content')
    <x-page-header
        title="Profil Kampus"
        breadcrumb="Profil Kampus"
        description="Informasi sejarah, visi, dan misi Politeknik Negeri Banjarmasin (menggunakan data contoh / placeholder)."
    />

    {{-- Sejarah Kampus --}}
    <section class="py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Tentang Institusi"
                title="{{ $profile['history_title'] }}"
                subtitle="Ringkasan sejarah institusi dalam format placeholder sebelum konten resmi tersedia."
            />

            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 md:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5">
                    <div class="aspect-[4/3] rounded-md bg-primary-container text-on-primary-container flex flex-col items-center justify-center p-6 text-center">
                        <svg class="w-14 h-14 text-accent mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" />
                        </svg>
                        <p class="text-title-sm text-on-primary">Placeholder Visual Kampus</p>
                        <p class="text-body-sm text-on-primary-container mt-1">{{ $profile['institution_name'] }}</p>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    <x-badge variant="status">Data Contoh / Placeholder</x-badge>
                    @foreach ($profile['history_paragraphs'] as $paragraph)
                        <p class="text-body-lg text-on-surface">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Visi dan Misi --}}
    <section class="bg-surface-container-low py-12 md:py-16 border-t border-outline-variant/60">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Arah Pengembangan"
                title="Visi dan Misi"
                subtitle="Landasan pengembangan pendidikan vokasi Politeknik Negeri Banjarmasin (placeholder)."
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <article class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant border-t-4 border-t-accent rounded-md p-6 md:p-8 flex flex-col justify-between">
                    <div>
                        <x-badge variant="accent">{{ $profile['vision_title'] }}</x-badge>
                        <h3 class="mt-4 text-headline-md text-primary">
                            Visi Institusi
                        </h3>
                        <p class="mt-4 text-body-lg text-on-surface leading-relaxed">
                            {{ $profile['vision_text'] }}
                        </p>
                    </div>
                    <p class="mt-6 pt-4 border-t border-outline-variant/70 text-body-sm text-on-surface-variant">
                        * Konten visi ini merupakan teks placeholder hingga dokumen resmi diisikan.
                    </p>
                </article>

                <article class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant border-t-4 border-t-primary rounded-md p-6 md:p-8">
                    <x-badge variant="primary">{{ $profile['mission_title'] }}</x-badge>
                    <h3 class="mt-4 text-headline-md text-primary">
                        Misi Institusi
                    </h3>

                    <ol class="mt-5 space-y-4">
                        @foreach ($profile['mission_items'] as $index => $mission)
                            <li class="flex items-start gap-3.5">
                                <span class="min-w-[26px] h-[26px] rounded-full bg-accent text-on-accent text-label-md font-semibold flex items-center justify-center tabular-nums shrink-0 mt-0.5">
                                    {{ $index + 1 }}
                                </span>
                                <p class="text-body-lg text-on-surface">
                                    {{ $mission }}
                                </p>
                            </li>
                        @endforeach
                    </ol>
                </article>
            </div>
        </div>
    </section>
@endsection
