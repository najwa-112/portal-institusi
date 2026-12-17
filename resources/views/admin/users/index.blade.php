@extends('layouts.admin')
@section('title','Manajemen Pengguna')
@section('page-title','Manajemen Pengguna')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="text-label-md text-tertiary uppercase tracking-[0.2px]">Administrasi</p>
            <h2 class="mt-1 font-display text-headline-md text-primary">Daftar Pengguna</h2>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center rounded-[8px] bg-primary text-on-primary px-4 py-2.5 text-label-lg hover:bg-primary-container transition-colors duration-150">Tambah Pengguna</a>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 md:p-5">
        <form method="GET" class="flex gap-3 items-end">
            <div class="flex-1">
                <label class="block text-label-md mb-1.5">Cari</label>
                <input type="search" name="q" value="{{ $search }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md" placeholder="Cari nama/email/role...">
            </div>
            <button class="rounded-[8px] bg-primary text-on-primary px-4 py-2.5 text-label-lg">Cari</button>
        </form>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant">
                <thead class="bg-surface-container-low">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Nama</th>
                        <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Email</th>
                        <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Role</th>
                        <th class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Status</th>
                        <th class="px-5 py-3.5 text-right text-label-md text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-5 py-4 text-body-md text-on-surface font-semibold">{{ $user->name }}</td>
                            <td class="px-5 py-4 text-body-sm text-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-5 py-4 text-body-sm text-on-surface-variant capitalize">{{ $user->role }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-label-sm {{ $user->is_active ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="rounded-[8px] border border-outline-variant px-3 py-1.5 text-label-md text-primary hover:bg-surface-container-low">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-[8px] border border-error/30 px-3 py-1.5 text-label-md text-error hover:bg-error-container">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-body-md text-on-surface-variant">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-outline-variant">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
