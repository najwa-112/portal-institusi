@extends('layouts.admin')
@section('title','Tambah Berita/Pengumuman')
@section('page-title','Tambah Berita/Pengumuman')
@section('content')
<div class="max-w-4xl bg-surface-container-lowest border border-outline-variant rounded-md p-6">
    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @include('admin.posts._form')
        <div class="flex items-center gap-3 pt-2">
            <button class="rounded-[8px] bg-primary text-on-primary px-5 py-2.5 text-label-lg">Simpan</button>
            <a href="{{ route('admin.posts.index') }}" class="rounded-[8px] border border-outline-variant px-5 py-2.5 text-label-lg text-primary">Batal</a>
        </div>
    </form>
</div>
@endsection
