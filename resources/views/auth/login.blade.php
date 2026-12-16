<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — Portal Politeknik Negeri Banjarmasin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-container-low text-on-surface">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <div class="hidden lg:flex flex-col justify-between bg-primary text-on-primary p-10 xl:p-14 border-r border-primary-container">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-[8px] bg-accent text-on-accent font-display text-[20px]">P</span>
                    <span>
                        <span class="block font-display text-[22px] leading-7">Portal Poliban</span>
                        <span class="block text-body-sm text-on-primary-container">Politeknik Negeri Banjarmasin</span>
                    </span>
                </a>
            </div>

            <div class="max-w-lg">
                <p class="text-label-lg text-accent uppercase tracking-[0.3px]">Sistem Administrasi</p>
                <h1 class="mt-4 font-display text-display-md text-on-primary">Kelola Informasi Kampus dengan Aman</h1>
                <p class="mt-4 text-body-lg text-on-primary-container">
                    Halaman ini digunakan oleh admin dan editor untuk mengelola konten Portal Institusi Politeknik Negeri Banjarmasin.
                </p>
                <div class="mt-8 space-y-3 text-body-md text-on-primary-container">
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-5 w-5 items-center justify-center rounded-full bg-accent/20 text-accent text-label-sm">1</span>
                        <span>Gunakan akun resmi yang telah terdaftar.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-5 w-5 items-center justify-center rounded-full bg-accent/20 text-accent text-label-sm">2</span>
                        <span>Akses fitur menyesuaikan peran admin atau editor.</span>
                    </div>
                </div>
            </div>

            <p class="text-body-sm text-on-primary-container/80">© {{ date('Y') }} Politeknik Negeri Banjarmasin</p>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md">
                <div class="lg:hidden mb-8">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] bg-accent text-on-accent font-display text-[18px]">P</span>
                        <span class="font-display text-[20px] text-primary">Portal Poliban</span>
                    </a>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 sm:p-8 shadow-sm">
                    <div class="mb-6">
                        <p class="text-label-md text-tertiary uppercase tracking-[0.2px]">Akses Terbatas</p>
                        <h2 class="mt-2 font-display text-headline-lg text-primary">Masuk ke Dashboard</h2>
                        <p class="mt-2 text-body-md text-on-surface-variant">Masukkan email dan kata sandi akun admin atau editor.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-[8px] border border-error/20 bg-error-container px-4 py-3 text-body-sm text-on-error-container" role="alert">
                            <p class="font-semibold">Login gagal.</p>
                            <p class="mt-1">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-label-md text-on-surface mb-1.5">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@poliban.ac.id"
                                class="w-full rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="password" class="block text-label-md text-on-surface mb-1.5">Kata Sandi</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                            >
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 text-body-sm text-on-surface-variant">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center rounded-[8px] bg-primary text-on-primary px-5 py-2.5 text-label-lg hover:bg-primary-container transition-colors duration-150 focus:outline-2 focus:outline-primary">
                            Masuk
                        </button>
                    </form>
                </div>

                <p class="mt-6 text-center text-body-sm text-on-surface-variant">
                    <a href="{{ route('home') }}" class="text-primary hover:underline">Kembali ke beranda</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
