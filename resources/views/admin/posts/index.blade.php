@extends('layouts.admin')
@section('title','Berita & Pengumuman')
@section('page-title','Berita & Pengumuman')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="text-label-md text-tertiary uppercase tracking-[0.2px]">Konten</p>
            <h2 class="mt-1 font-display text-headline-md text-primary">Daftar Berita & Pengumuman</h2>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center rounded-[8px] bg-primary text-on-primary px-4 py-2.5 text-label-lg hover:bg-primary-container transition-colors duration-150">Tambah Data</a>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 md:p-5">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 items-end">
            <div class="flex-1">
                <label class="block text-label-md text-on-surface mb-1.5">Cari</label>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, slug, kategori..." class="w-full rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md">
            </div>
            <div>
                <label class="block text-label-md text-on-surface mb-1.5">Tipe</label>
                <select name="type" class="rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md">
                    <option value="">Semua</option>
                    <option value="berita" @selected($type==='berita')>Berita</option>
                    <option value="pengumuman" @selected($type==='pengumuman')>Pengumuman</option>
                </select>
            </div>
            <button class="rounded-[8px] bg-primary text-on-primary px-4 py-2.5 text-label-lg">Filter</button>
        </form>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant">
                <thead class="bg-surface-container-low"><tr>
                    <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Judul</th>
                    <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Tipe</th>
                    <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Status</th>
                    <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Tanggal</th>
                    <th class="px-5 py-3.5 text-right text-label-md text-on-surface-variant">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-outline-variant">
                @forelse($posts as $post)
                    <tr>
                        <td class="px-5 py-4 text-body-md text-on-surface"><div class="font-semibold">{{ $post->title }}</div><div class="text-body-sm text-on-surface-variant">{{ $post->slug }}</div></td>
                        <td class="px-5 py-4 text-body-sm text-on-surface-variant capitalize">{{ $post->type }}</td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-label-sm {{ $post->status==='published' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ $post->status }}</span></td>
                        <td class="px-5 py-4 text-body-sm text-on-surface-variant tabular-nums">{{ $post->published_at?->format('d M Y') ?? '-' }}</td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.posts.edit',$post) }}" class="rounded-[8px] border border-outline-variant px-3 py-1.5 text-label-md text-primary hover:bg-surface-container-low">Edit</a>
                                <form method="POST" action="{{ route('admin.posts.destroy',$post) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="rounded-[8px] border border-error/30 px-3 py-1.5 text-label-md text-error hover:bg-error-container">Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-body-md text-on-surface-variant">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())<div class="px-5 py-4 border-t border-outline-variant">{{ $posts->links() }}</div>@endif
    </div>
</div>
@endsection
