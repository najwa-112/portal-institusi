@extends('layouts.admin')
@section('title','Edit Testimoni')
@section('page-title','Edit Testimoni')
@section('content')
<div class="max-w-4xl bg-surface-container-lowest border border-outline-variant rounded-md p-6"><form method="POST" action="{{ route('admin.testimonials.update',$testimonial) }}" enctype="multipart/form-data" class="space-y-5">@csrf @method('PUT') @include('admin.testimonials._form', ['testimonial'=>$testimonial])<div class="flex gap-3 pt-2"><button class="rounded-[8px] bg-primary text-on-primary px-5 py-2.5 text-label-lg">Perbarui</button><a href="{{ route('admin.testimonials.index') }}" class="rounded-[8px] border border-outline-variant px-5 py-2.5 text-label-lg text-primary">Batal</a></div></form></div>
@endsection
