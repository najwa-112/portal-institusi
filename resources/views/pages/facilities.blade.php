@extends('layouts.app')

@section('title', 'Fasilitas Kampus')

@section('content')
    <x-page-header
        title="Fasilitas Kampus"
        breadcrumb="Fasilitas Kampus"
        description="Informasi fasilitas dan sarana prasarana pendukung kegiatan akademik serta kemahasiswaan (menggunakan data contoh / placeholder)."
    />

    <section class="py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            <x-section-title
                eyebrow="Sarana & Prasarana"
                title="Fasilitas Pendukung Pembelajaran"
                subtitle="Daftar sarana kampus contoh yang ditampilkan untuk meninjau tata letak informasi fasilitas."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($facilities as $facility)
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col transition duration-150 hover:border-primary">
                        <div class="h-44 bg-primary-container text-on-primary-container flex flex-col items-center justify-center p-5 text-center relative overflow-hidden">
                            <div class="absolute inset-0 opacity-20" aria-hidden="true">
                                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 400 180" preserveAspectRatio="none">
                                    <circle cx="340" cy="30" r="85" stroke="#F6BE2C" stroke-width="1.5" />
                                </svg>
                            </div>
                            <div class="relative z-10">
                                <svg class="w-10 h-10 mx-auto text-accent mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                </svg>
                                <span class="text-label-md text-on-primary-container">{{ $facility['visual_label'] }}</span>
                            </div>
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-3">
                                <x-badge variant="status">{{ $facility['category'] }}</x-badge>
                            </div>

                            <h3 class="text-title-lg text-primary">
                                {{ $facility['name'] }}
                            </h3>

                            <p class="mt-1 text-body-sm text-tertiary font-semibold">
                                {{ $facility['location'] }}
                            </p>

                            <p class="mt-3 text-body-md text-on-surface-variant flex-1">
                                {{ $facility['description'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
