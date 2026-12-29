@extends('layouts.public')

@section('title', 'Katalog Inovasi & Status HKI — Portal Pusat Inovasi & HKI')

@php
    $activeNav = 'katalog';
    $hasActiveFilters = $filters['q'] !== '' || $filters['ip_type'] !== 'Semua' || $filters['status'] !== 'Semua';
@endphp

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg md:py-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary">
                    Katalog Inovasi &amp; Status HKI
                </h1>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                    Telusuri karya inovasi dosen, peneliti, dan mahasiswa beserta status perlindungan kekayaan intelektualnya.
                </p>
            </div>

            <form method="GET" action="{{ route('catalog.index') }}" x-data class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                <label class="md:col-span-5 flex flex-col gap-gutter-xs min-w-0">
                    <span class="font-label text-label-md text-light-on-surface">Cari Inovasi atau Inventor</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                        <input name="q" value="{{ $filters['q'] }}" type="search" placeholder="Ketik judul inovasi atau nama inventor..." class="w-full min-w-0 pl-10 pr-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                    </div>
                </label>

                <label class="md:col-span-3 flex flex-col gap-gutter-xs min-w-0">
                    <span class="font-label text-label-md text-light-on-surface">Jenis HKI</span>
                    <select name="ip_type" @change="$el.form.submit()" class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                        <option value="Semua" @selected($filters['ip_type'] === 'Semua')>Semua</option>
                        @foreach ($ipTypes as $type)
                            <option value="{{ $type }}" @selected($filters['ip_type'] === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="md:col-span-2 flex flex-col gap-gutter-xs min-w-0">
                    <span class="font-label text-label-md text-light-on-surface">Status HKI</span>
                    <select name="status" @change="$el.form.submit()" class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                        <option value="Semua" @selected($filters['status'] === 'Semua')>Semua</option>
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected($filters['status'] === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="md:col-span-2 flex items-center gap-gutter-sm">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change ease-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_list</span>
                        <span>Cari</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg md:py-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">
                Menampilkan {{ $innovations->total() }} dari {{ $totalAll }} karya inovasi
            </p>
            @if ($hasActiveFilters)
                <a href="{{ route('catalog.index') }}" class="font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                    Reset Filter
                </a>
            @endif
        </div>

        @if ($innovations->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($innovations as $item)
                    <x-innovation-card :innovation="$item" heading-tag="h2" />
                @endforeach
            </div>

            {{ $innovations->links('components.pagination') }}
        @else
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-display-lg text-light-on-surface-variant" aria-hidden="true">search_off</span>
                <h2 class="font-headline text-headline-sm text-light-primary">Tidak ada inovasi yang sesuai</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Ubah kata kunci pencarian atau pilih filter Jenis dan Status HKI lainnya.</p>
                @if ($hasActiveFilters)
                    <a href="{{ route('catalog.index') }}" class="mt-2 inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-md hover:bg-light-surface-container-low transition-colors">
                        Tampilkan Semua Inovasi
                    </a>
                @endif
            </div>
        @endif
    </section>
@endsection
