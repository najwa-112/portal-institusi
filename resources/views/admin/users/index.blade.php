@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <p class="text-label-md text-tertiary uppercase tracking-[0.2px]">Administrasi</p>
                <h2 class="mt-1 font-display text-headline-md text-primary">Daftar Pengguna</h2>
                <p class="mt-2 text-body-md text-on-surface-variant">Kelola akun admin dan editor Portal Institusi Poliban.</p>
            </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-outline-variant">
                    <thead class="bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Nama</th>
                            <th scope="col" class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Email</th>
                            <th scope="col" class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Peran</th>
                            <th scope="col" class="px-5 py-3.5 text-left text-label-md text-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant bg-surface-container-lowest">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-5 py-4 text-body-md text-on-surface">
                                    <span class="font-semibold">{{ $user->name }}</span>
                                </td>
                                <td class="px-5 py-4 text-body-md text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-label-sm {{ $user->role === 'admin' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container-high text-on-surface-variant' }} capitalize">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center rounded-full bg-success-container px-2.5 py-1 text-label-sm text-on-success-container">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-error-container px-2.5 py-1 text-label-sm text-on-error-container">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-body-md text-on-surface-variant">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-4 border-t border-outline-variant bg-surface-container-low/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
