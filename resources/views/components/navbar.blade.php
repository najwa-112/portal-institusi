@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil Kampus', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'route' => 'study-programs', 'active' => request()->routeIs('study-programs')],
        ['label' => 'Fasilitas', 'route' => 'facilities', 'active' => request()->routeIs('facilities')],
        ['label' => 'Berita', 'route' => 'news.*', 'url_route' => 'news.index', 'active' => request()->routeIs('news.*')],
    ];
@endphp

<header
    x-data="{ mobileMenuOpen: false }"
    @keydown.escape.window="mobileMenuOpen = false"
    class="sticky top-0 z-40 bg-primary text-on-primary border-b border-primary-container"
>
    <div class="h-1 bg-accent"></div>

    <div class="max-w-[1280px] mx-auto px-4 md:px-6">
        <div class="flex h-16 md:h-[72px] items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-[8px] bg-accent text-on-accent flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L2 8l10 5 10-5-10-5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 10.5V16c0 1.657 2.686 3 6 3s6-1.343 6-3v-5.5" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base md:text-lg leading-tight text-on-primary truncate">
                        Politeknik Negeri Banjarmasin
                    </p>
                    <p class="text-label-sm text-on-primary-container truncate">
                        Portal Institusi
                    </p>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1">
                @foreach ($navItems as $item)
                    @php
                        $targetRoute = $item['url_route'] ?? $item['route'];
                    @endphp
                    <a
                        href="{{ route($targetRoute) }}"
                        @class([
                            'px-3.5 py-2 rounded-[8px] text-label-lg transition-colors duration-150 focus:outline-2 focus:outline-accent',
                            'bg-primary-container text-accent border-b-2 border-accent' => $item['active'],
                            'text-on-primary/90 hover:text-accent hover:bg-primary-container/70' => !$item['active'],
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-controls="mobile-navigation"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-[8px] border border-on-primary-container/30 text-on-primary hover:bg-primary-container focus:outline-2 focus:outline-accent"
            >
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav
            id="mobile-navigation"
            aria-label="Navigasi mobile"
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden pb-4 pt-2 border-t border-primary-container space-y-1"
        >
            @foreach ($navItems as $item)
                @php
                    $targetRoute = $item['url_route'] ?? $item['route'];
                @endphp
                <a
                    href="{{ route($targetRoute) }}"
                    @click="mobileMenuOpen = false"
                    @class([
                        'block px-3.5 py-2.5 rounded-[8px] text-label-lg transition-colors duration-150',
                        'bg-primary-container text-accent border-l-4 border-accent' => $item['active'],
                        'text-on-primary/90 hover:bg-primary-container/70 hover:text-accent' => !$item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
