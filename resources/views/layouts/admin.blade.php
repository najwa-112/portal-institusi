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
    <div class="min-h-screen lg:flex">
        <aside class="bg-primary text-on-primary lg:w-[260px] lg:min-h-screen border-b lg:border-b-0 lg:border-r border-primary-container">
            <div class="px-6 py-5 border-b border-primary-container/70">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] bg-accent text-on-accent font-display text-[18px]">P</span>
                    <span class="min-w-0">
                        <span class="block font-display text-[18px] leading-6 text-on-primary">Portal Poliban</span>
                        <span class="block text-label-sm tracking-[0.2px] text-on-primary-container/80">Panel Administrasi</span>
                    </span>
                </a>
            </div>

            <nav class="px-4 py-4 space-y-1" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 rounded-[8px] px-3 py-2.5 text-body-md transition-colors duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-on-primary' : 'text-on-primary-container hover:bg-primary-container/60 hover:text-on-primary' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 rounded-[8px] px-3 py-2.5 text-body-md transition-colors duration-150 {{ request()->routeIs('admin.users.*') ? 'bg-primary-container text-on-primary' : 'text-on-primary-container hover:bg-primary-container/60 hover:text-on-primary' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </a>
                @endif
            </nav>

            <div class="px-6 py-5 mt-auto border-t border-primary-container/70 lg:absolute lg:bottom-0 lg:left-0 lg:w-[260px]">
                <p class="text-label-sm text-on-primary-container/70">Masuk sebagai</p>
                <p class="mt-1 text-body-md text-on-primary truncate">{{ auth()->user()->name }}</p>
                <p class="text-body-sm text-on-primary-container/80 capitalize">{{ auth()->user()->role }}</p>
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

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
