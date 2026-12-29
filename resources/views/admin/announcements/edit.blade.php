@extends('layouts.admin')

@section('title', 'Edit Pengumuman - Admin Sentra HKI')

@section('content')
    <header class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:text-light-primary transition-colors w-fit">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Pengumuman</span>
        </a>
        <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary">Edit Pengumuman</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui informasi pengumuman.</p>
    </header>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-lg max-w-4xl">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="flex flex-col">
            @csrf
            @method('PUT')
            @include('admin.announcements._form')
        </form>
    </section>
@endsection
