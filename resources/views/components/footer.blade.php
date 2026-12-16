@props([
    'footer' => [],
])

@php
    $institution = $footer['institution'] ?? 'Politeknik Negeri Banjarmasin';
    $tagline = $footer['tagline'] ?? 'Portal Institusi Pendidikan Tinggi Vokasi [Data Contoh].';
    $address = $footer['address'] ?? '[Alamat Resmi Kampus — Placeholder]';
    $phone = $footer['phone'] ?? '[Nomor Telepon Resmi — Placeholder]';
    $email = $footer['email'] ?? '[email-resmi@placeholder.poliban.example]';
    $systemLinks = $footer['system_links'] ?? [];
@endphp

<footer class="bg-primary text-on-primary border-t-4 border-accent mt-16">
    <div class="max-w-[1280px] mx-auto px-4 md:px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-[8px] bg-accent text-on-accent flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L2 8l10 5 10-5-10-5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 10.5V16c0 1.657 2.686 3 6 3s6-1.343 6-3v-5.5" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-display text-lg text-on-primary">{{ $institution }}</p>
                        <p class="text-body-sm text-on-primary-container">{{ $tagline }}</p>
                    </div>
                </div>

                <div class="space-y-2 text-body-md text-on-primary-container pt-2">
                    <p class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <span>{{ $address }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        <span>{{ $phone }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        <span>{{ $email }}</span>
                    </p>
                </div>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-title-md text-accent mb-4">Informasi Publik</h2>
                <ul class="space-y-2.5 text-body-md text-on-primary-container">
                    <li><a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-accent transition-colors duration-150">Profil Kampus</a></li>
                    <li><a href="{{ route('study-programs') }}" class="hover:text-accent transition-colors duration-150">Program Studi</a></li>
                    <li><a href="{{ route('facilities') }}" class="hover:text-accent transition-colors duration-150">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-accent transition-colors duration-150">Berita Kampus</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h2 class="text-title-md text-accent mb-4">Tautan Sistem Informasi</h2>
                <ul class="space-y-2.5 text-body-md text-on-primary-container">
                    @forelse ($systemLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="inline-flex items-center gap-2 hover:text-accent transition-colors duration-150">
                                <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                                <span>{{ $link['label'] }}</span>
                            </a>
                        </li>
                    @empty
                        <li>[Placeholder Tautan Sistem Informasi]</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-primary-container flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-body-sm text-on-primary-container">
            <p>&copy; {{ date('Y') }} {{ $institution }}. Seluruh hak cipta dilindungi.</p>
            <p>Tampilan frontend halaman publik menggunakan data contoh / placeholder.</p>
        </div>
    </div>
</footer>
