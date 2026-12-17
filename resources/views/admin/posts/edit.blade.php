@extends('layouts.admin')
@section('title','Edit Berita/Pengumuman')
@section('page-title','Edit Berita/Pengumuman')
@section('content')
<div class="max-w-4xl bg-surface-container-lowest border border-outline-variant rounded-md p-6">
    <form method="POST" action="{{ route('admin.posts.update',$post) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')
        @include('admin.posts._form', ['post' => $post])
        <div class="flex items-center gap-3 pt-2">
            <button class="rounded-[8px] bg-primary text-on-primary px-5 py-2.5 text-label-lg">Perbarui</button>
            <a href="{{ route('admin.posts.index') }}" class="rounded-[8px] border border-outline-variant px-5 py-2.5 text-label-lg text-primary">Batal</a>
        </div>
    </form>
</div>
@endsection
