@extends('layouts.admin')

@section('title', 'Detail Berita - Admin Sentra HKI')

@section('content')
    <header class="flex flex-col sm:flex-row sm:items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
            <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:text-light-primary transition-colors w-fit">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>
            <h1 class="font-headline text-headline-md md:text-headline-lg text-light-primary text-balance">{{ $news->title }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Diterbitkan: {{ $news->formattedPublishedDate() }}</p>
        </div>
        <div class="flex items-center gap-gutter-sm shrink-0">
            <a href="{{ route('admin.news.edit', $news) }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                <span>Edit</span>
            </a>
        </div>
    </header>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden max-w-4xl">
        <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-56 md:h-72 object-cover">
        <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-1">
                    <dt class="font-label text-label-sm text-light-on-surface-variant">Slug</dt>
                    <dd class="font-mono text-mono-md text-light-on-surface break-all">{{ $news->slug }}</dd>
                </div>
                <div class="flex flex-col gap-1">
                    <dt class="font-label text-label-sm text-light-on-surface-variant">Tanggal Terbit</dt>
                    <dd class="font-body text-body-md text-light-on-surface">{{ $news->published_at?->format('d M Y H:i') ?? '-' }}</dd>
                </div>
            </dl>
            <div class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                <h2 class="font-label text-label-md text-light-on-surface-variant">Isi Berita</h2>
                <div class="font-body text-body-md text-light-on-surface whitespace-pre-line">{{ $news->content }}</div>
            </div>
        </div>
    </section>
@endsection
