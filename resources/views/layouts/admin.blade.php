<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Admin Portal Poliban</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-background">
    @php
        $user = auth()->user();
        $navLink = function (string $route, string $label, string $pattern = null) {
            $active = request()->routeIs($pattern ?? $route);
            $base = 'flex items-center gap-3 rounded-[8px] px-3 py-2.5 text-body-md transition-colors duration-150 ';
            $classes = $active ? 'bg-primary-container text-on-primary' : 'text-on-primary-container hover:bg-primary-container/60 hover:text-on-primary';
            return [$active, $base.$classes];
        };
    @endphp
    <div class="min-h-screen lg:flex">
        <aside class="bg-primary text-on-primary lg:w-[260px] lg:min-h-screen border-b lg:border-b-0 lg:border-r border-primary-container flex flex-col">
            <div class="px-6 py-5 border-b border-primary-container/70">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] bg-accent text-on-accent font-display text-[18px]">P</span>
                    <span class="min-w-0">
                        <span class="block font-display text-[18px] leading-6 text-on-primary">Portal Poliban</span>
                        <span class="block text-label-sm tracking-[0.2px] text-on-primary-container/80">Panel Administrasi</span>
                    </span>
                </a>
            </div>

            <nav class="px-4 py-4 space-y-1 flex-1" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" class="{{ $navLink('admin.dashboard','Dashboard')[1] }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.posts.index') }}" class="{{ $navLink('admin.posts.index','Berita','admin.posts.*')[1] }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5" /></svg>
                    <span>Berita & Pengumuman</span>
                </a>

                @if ($user?->isAdmin())
                    <div class="pt-3 mt-3 border-t border-primary-container/50">
                        <p class="px-3 pb-2 text-label-sm uppercase tracking-[0.2px] text-on-primary-container/60">Konten Situs</p>
                    </div>
                    <a href="{{ route('admin.pages.index') }}" class="{{ $navLink('admin.pages.index','Halaman','admin.pages.*')[1] }}"><span class="w-5 h-5 shrink-0 text-center text-label-sm">P</span><span>Halaman Profil</span></a>
                    <a href="{{ route('admin.study-programs.index') }}" class="{{ $navLink('admin.study-programs.index','Prodi','admin.study-programs.*')[1] }}"><span class="w-5 h-5 shrink-0 text-center text-label-sm">S</span><span>Program Studi</span></a>
                    <a href="{{ route('admin.facilities.index') }}" class="{{ $navLink('admin.facilities.index','Fasilitas','admin.facilities.*')[1] }}"><span class="w-5 h-5 shrink-0 text-center text-label-sm">F</span><span>Fasilitas</span></a>
                    <a href="{{ route('admin.hero-slides.index') }}" class="{{ $navLink('admin.hero-slides.index','Hero','admin.hero-slides.*')[1] }}"><span class="w-5 h-5 shrink-0 text-center text-label-sm">H</span><span>Hero Slide</span></a>
                    <a href="{{ route('admin.testimonials.index') }}" class="{{ $navLink('admin.testimonials.index','Testimoni','admin.testimonials.*')[1] }}"><span class="w-5 h-5 shrink-0 text-center text-label-sm">T</span><span>Testimoni</span></a>
                    <a href="{{ route('admin.site-links.index') }}" class="{{ $navLink('admin.site-links.index','Tautan','admin.site-links.*')[1] }}"><span class="w-5 h-5 shrink-0 text-center text-label-sm">L</span><span>Tautan Sistem</span></a>
                    <a href="{{ route('admin.student-achievements.index') }}" class="{{ $navLink('admin.student-achievements.index','Prestasi','admin.student-achievements.*')[1] }}"><span class="w-5 h-5 shrink-0 text-center text-label-sm">A</span><span>Prestasi & Kegiatan</span></a>
                    <div class="pt-3 mt-3 border-t border-primary-container/50">
                        <p class="px-3 pb-2 text-label-sm uppercase tracking-[0.2px] text-on-primary-container/60">Administrasi</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="{{ $navLink('admin.users.index','Pengguna','admin.users.*')[1] }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                        <span>Manajemen Pengguna</span>
                    </a>
                @endif
            </nav>

            <div class="px-6 py-5 border-t border-primary-container/70">
                <p class="text-label-sm text-on-primary-container/70">Masuk sebagai</p>
                <p class="mt-1 text-body-md text-on-primary truncate">{{ $user?->name }}</p>
                <p class="text-body-sm text-on-primary-container/80 capitalize">{{ $user?->role }}</p>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="bg-surface-container-lowest border-b border-outline-variant">
                <div class="px-4 md:px-6 py-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-label-md text-tertiary uppercase tracking-[0.2px]">Portal Institusi Poliban</p>
                        <h1 class="mt-1 font-display text-headline-md text-primary">@yield('page-title', 'Dashboard')</h1>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center rounded-[8px] border border-outline-variant bg-surface-container-lowest px-4 py-2 text-label-lg text-primary hover:bg-surface-container-low transition-colors duration-150">
                            Lihat Situs
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-[8px] bg-primary text-on-primary px-4 py-2 text-label-lg hover:bg-primary-container transition-colors duration-150">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="px-4 md:px-6 py-6 md:py-8">
                @if (session('status'))
                    <div class="mb-6 rounded-md border border-success/20 bg-success-container px-4 py-3 text-body-md text-on-success-container">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-md border border-error/20 bg-error-container px-4 py-3 text-body-sm text-on-error-container">
                        <p class="font-semibold">Periksa kembali input Anda.</p>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
