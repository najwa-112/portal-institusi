@extends('layouts.admin')
@section('title','Tambah Hero Slide')
@section('page-title','Tambah Hero Slide')
@section('content')
<div class="max-w-4xl bg-surface-container-lowest border border-outline-variant rounded-md p-6"><form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="space-y-5">@csrf @include('admin.hero-slides._form')<div class="flex gap-3 pt-2"><button class="rounded-[8px] bg-primary text-on-primary px-5 py-2.5 text-label-lg">Simpan</button><a href="{{ route('admin.hero-slides.index') }}" class="rounded-[8px] border border-outline-variant px-5 py-2.5 text-label-lg text-primary">Batal</a></div></form></div>
@endsection
