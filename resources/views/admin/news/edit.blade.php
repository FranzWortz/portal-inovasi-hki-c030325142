@extends('layouts.admin')

@section('title', 'Edit Berita - Admin Sentra HKI')

@section('content')
    <header class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:text-light-primary transition-colors w-fit">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Berita</span>
        </a>
        <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary">Edit Berita</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui informasi berita.</p>
    </header>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-lg max-w-4xl">
        <form method="POST" action="{{ route('admin.news.update', $news) }}" class="flex flex-col">
            @csrf
            @method('PUT')
            @include('admin.news._form')
        </form>
    </section>
@endsection
