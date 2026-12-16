@extends('layouts.app')

@section('title', 'Daftar Berita')

@section('content')
    <x-page-header
        title="Berita & Pengumuman Kampus"
        breadcrumb="Berita"
        description="Kumpulan informasi berita kegiatan dan pengumuman Politeknik Negeri Banjarmasin (menggunakan data contoh / placeholder)."
    />

    <section class="py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6">
            {{-- Form Pencarian Berita --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 md:p-6 mb-8">
                <form method="GET" action="{{ route('news.index') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                    <div class="flex-1">
                        <label for="search-news" class="block text-label-md text-on-surface mb-1.5">
                            Cari Berita atau Pengumuman
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-on-surface-variant">
                                <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <input
                                id="search-news"
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Masukkan kata kunci judul, kategori, atau topik..."
                                class="w-full rounded-[8px] border border-outline-variant bg-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-primary text-on-primary px-5 py-2.5 text-label-lg hover:bg-primary-container transition-colors duration-150 focus:outline-2 focus:outline-primary"
                        >
                            <span>Cari</span>
                        </button>

                        @if ($search !== '')
                            <a
                                href="{{ route('news.index') }}"
                                class="inline-flex items-center justify-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2.5 text-label-lg text-primary hover:bg-surface-container-low transition-colors duration-150"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <div class="mt-4 pt-3 border-t border-outline-variant/60 flex flex-wrap items-center justify-between gap-2 text-body-sm text-on-surface-variant">
                    <p class="tabular-nums">
                        @if ($search !== '')
                            Menampilkan <strong class="text-on-surface">{{ $posts->total() }}</strong> hasil untuk kata kunci "<strong class="text-primary">{{ $search }}</strong>".
                        @else
                            Menampilkan <strong class="text-on-surface">{{ $posts->count() }}</strong> dari <strong class="text-on-surface">{{ $posts->total() }}</strong> berita contoh.
                        @endif
                    </p>
                    <p>Halaman {{ $posts->currentPage() }} dari {{ max(1, $posts->lastPage()) }}</p>
                </div>
            </div>

            {{-- Daftar Kartu Berita --}}
            @if ($posts->isEmpty())
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-10 text-center space-y-3">
                    <p class="text-title-lg text-primary">Berita Tidak Ditemukan</p>
                    <p class="text-body-md text-on-surface-variant max-w-md mx-auto">
                        Tidak ada berita contoh yang cocok dengan kata kunci pencarian Anda. Silakan gunakan kata kunci lain atau lihat semua berita.
                    </p>
                    <div class="pt-2">
                        <a
                            href="{{ route('news.index') }}"
                            class="inline-flex items-center rounded-[8px] bg-primary text-on-primary px-4 py-2 text-label-lg hover:bg-primary-container transition-colors duration-150"
                        >
                            Tampilkan Semua Berita
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                {{-- Paginasi --}}
                @if ($posts->hasPages())
                    <nav aria-label="Navigasi halaman berita" class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-outline-variant pt-6">
                        <div class="text-body-sm text-on-surface-variant tabular-nums">
                            Data {{ $posts->firstItem() }}–{{ $posts->lastItem() }} dari {{ $posts->total() }}
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($posts->onFirstPage())
                                <span class="inline-flex items-center rounded-[8px] border border-outline-variant bg-surface-container-high px-3.5 py-2 text-label-md text-on-surface-variant opacity-60 cursor-not-allowed">
                                    Sebelumnya
                                </span>
                            @else
                                <a
                                    href="{{ $posts->previousPageUrl() }}"
                                    class="inline-flex items-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3.5 py-2 text-label-md text-primary hover:bg-surface-container-low hover:border-primary transition-colors duration-150"
                                >
                                    Sebelumnya
                                </a>
                            @endif

                            @for ($page = 1; $page <= $posts->lastPage(); $page++)
                                @if ($page === $posts->currentPage())
                                    <span
                                        aria-current="page"
                                        class="inline-flex items-center justify-center min-w-[38px] h-[38px] rounded-[8px] bg-primary text-on-primary px-3 text-label-md tabular-nums"
                                    >
                                        {{ $page }}
                                    </span>
                                @else
                                    <a
                                        href="{{ $posts->url($page) }}"
                                        class="inline-flex items-center justify-center min-w-[38px] h-[38px] rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 text-label-md text-primary hover:bg-surface-container-low hover:border-primary tabular-nums transition-colors duration-150"
                                    >
                                        {{ $page }}
                                    </a>
                                @endif
                            @endfor

                            @if ($posts->hasMorePages())
                                <a
                                    href="{{ $posts->nextPageUrl() }}"
                                    class="inline-flex items-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3.5 py-2 text-label-md text-primary hover:bg-surface-container-low hover:border-primary transition-colors duration-150"
                                >
                                    Berikutnya
                                </a>
                            @else
                                <span class="inline-flex items-center rounded-[8px] border border-outline-variant bg-surface-container-high px-3.5 py-2 text-label-md text-on-surface-variant opacity-60 cursor-not-allowed">
                                    Berikutnya
                                </span>
                            @endif
                        </div>
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
