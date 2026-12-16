@extends('layouts.app')

@section('title', 'Program Studi')

@section('content')
    <x-page-header
        title="Program Studi"
        breadcrumb="Program Studi"
        description="Informasi jurusan dan program studi pendidikan vokasi di Politeknik Negeri Banjarmasin (menggunakan data contoh / placeholder)."
    />

    <section class="py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 md:px-6 space-y-12">
            @foreach ($departments as $department)
                <div>
                    <x-section-title
                        eyebrow="Jurusan"
                        :title="$department['department']"
                        :subtitle="$department['description']"
                    />

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($department['programs'] as $program)
                            <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col justify-between transition duration-150 hover:border-primary">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                        <span class="text-mono-md text-primary bg-surface-container-low border border-outline-variant rounded-sm px-2.5 py-1">
                                            {{ $program['code'] }}
                                        </span>
                                        <x-badge variant="success">{{ $program['accreditation'] }}</x-badge>
                                    </div>

                                    <h3 class="text-title-lg text-primary">
                                        {{ $program['name'] }}
                                    </h3>

                                    <p class="mt-1 text-label-md text-tertiary">
                                        {{ $program['level'] }}
                                    </p>

                                    <p class="mt-3 text-body-md text-on-surface-variant">
                                        {{ $program['summary'] }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
