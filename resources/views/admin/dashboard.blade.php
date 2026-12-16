@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6">
            <p class="text-label-md text-tertiary uppercase tracking-[0.2px]">Selamat Datang</p>
            <h2 class="mt-2 font-display text-headline-md text-primary">{{ auth()->user()->name }}</h2>
            <p class="mt-2 text-body-md text-on-surface-variant max-w-2xl">
                Anda masuk sebagai <span class="font-semibold text-on-surface capitalize">{{ auth()->user()->role }}</span>.
                Gunakan panel ini untuk mengelola informasi Portal Institusi Politeknik Negeri Banjarmasin sesuai hak akses Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5">
                <p class="text-label-md text-on-surface-variant">Berita & Pengumuman</p>
                <p class="mt-2 font-display text-display-md text-primary tabular-nums">{{ $stats['posts'] }}</p>
                <p class="mt-1 text-body-sm text-on-surface-variant">Total data post</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5">
                <p class="text-label-md text-on-surface-variant">Program Studi</p>
                <p class="mt-2 font-display text-display-md text-primary tabular-nums">{{ $stats['studyPrograms'] }}</p>
                <p class="mt-1 text-body-sm text-on-surface-variant">Total program studi</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5">
                <p class="text-label-md text-on-surface-variant">Fasilitas Kampus</p>
                <p class="mt-2 font-display text-display-md text-primary tabular-nums">{{ $stats['facilities'] }}</p>
                <p class="mt-1 text-body-sm text-on-surface-variant">Total fasilitas</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5">
                <p class="text-label-md text-on-surface-variant">Prestasi & Kegiatan</p>
                <p class="mt-2 font-display text-display-md text-primary tabular-nums">{{ $stats['achievements'] }}</p>
                <p class="mt-1 text-body-sm text-on-surface-variant">Total galeri mahasiswa</p>
            </div>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-md p-5">
            <h3 class="text-title-md text-on-surface">Hak Akses Peran</h3>
            <ul class="mt-3 space-y-2 text-body-md text-on-surface-variant">
                <li><span class="font-semibold text-on-surface">Admin:</span> dapat mengelola seluruh konten dan manajemen pengguna.</li>
                <li><span class="font-semibold text-on-surface">Editor:</span> dapat mengelola berita dan pengumuman.</li>
            </ul>
        </div>
    </div>
@endsection
