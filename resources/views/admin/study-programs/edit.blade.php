@extends('layouts.admin')
@section('title','Edit Program Studi')
@section('page-title','Edit Program Studi')
@section('content')
<div class="max-w-4xl bg-surface-container-lowest border border-outline-variant rounded-md p-6">
<form method="POST" action="{{ route('admin.study-programs.update',$studyProgram) }}" enctype="multipart/form-data" class="space-y-5">@csrf @method('PUT')
@include('admin.study-programs._form', ['studyProgram'=>$studyProgram])
<div class="flex gap-3 pt-2"><button class="rounded-[8px] bg-primary text-on-primary px-5 py-2.5 text-label-lg">Perbarui</button><a href="{{ route('admin.study-programs.index') }}" class="rounded-[8px] border border-outline-variant px-5 py-2.5 text-label-lg text-primary">Batal</a></div>
</form></div>
@endsection
