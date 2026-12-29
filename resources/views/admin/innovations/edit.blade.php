@extends('layouts.admin')

@section('title', 'Edit Inovasi — Admin Sentra HKI')

@section('content')
    <header class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.innovations.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary self-start mb-1">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Inovasi</span>
        </a>
        <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary">
            Edit Data Inovasi
        </h1>
        <p class="font-body text-body-md text-light-on-surface-variant break-words">
            Perbarui informasi karya inovasi dan status perlindungan HKI.
        </p>
    </header>

    <section class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md md:p-gutter-xl shadow-sm">
        <form method="POST" action="{{ route('admin.innovations.update', $innovation) }}">
            @csrf
            @method('PUT')
            @include('admin.innovations._form')
        </form>
    </section>
@endsection
