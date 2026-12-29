@extends('layouts.public')

@section('title', $innovation->title . ' — Portal Pusat Inovasi & HKI')

@php
    $activeNav = 'katalog';
@endphp

@section('content')
    <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg lg:py-gutter-xl flex flex-col gap-gutter-lg">
        <div>
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Katalog</span>
            </a>
        </div>

        <article class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg min-w-0">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ $innovation->image_url }}" alt="{{ $innovation->title }}" class="w-full h-56 md:h-80 object-cover bg-light-surface-container">
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-primary">Informasi Pendaftaran HKI</h2>
                    <dl class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                        <div class="flex items-center justify-between gap-gutter-md pt-1">
                            <dt class="font-body text-body-md text-light-on-surface-variant shrink-0">Jenis HKI</dt>
                            <dd class="font-title text-title-md text-light-on-surface text-right">{{ $innovation->ip_type }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-md pt-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant shrink-0">Nomor Pendaftaran</dt>
                            <dd class="font-mono text-mono-md text-light-primary tabular-nums text-right break-all">{{ $innovation->registration_number ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-md pt-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant shrink-0">Tanggal Pengajuan</dt>
                            <dd class="font-body text-body-md text-light-on-surface tabular-nums text-right">{{ $innovation->formattedSubmissionDate() }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-md pt-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant shrink-0">Status Perlindungan</dt>
                            <dd>
                                <x-status-badge :status="$innovation->status" size="md" />
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-lg min-w-0">
                <div class="flex flex-col gap-gutter-sm border-b border-light-outline-variant pb-gutter-lg">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="font-label text-label-md text-light-secondary">{{ $innovation->ip_type }}</span>
                        <x-status-badge :status="$innovation->status" />
                    </div>
                    <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary text-balance break-words">
                        {{ $innovation->title }}
                    </h1>
                    <div class="flex items-start gap-gutter-sm pt-gutter-xs text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0 mt-0.5" aria-hidden="true">person</span>
                        <span class="font-body text-body-md text-light-on-surface break-words min-w-0">
                            Inventor: <strong>{{ $innovation->inventor }}</strong>
                        </span>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-primary">Deskripsi Lengkap Inovasi</h2>
                    @foreach ($innovation->summaryParagraphs() as $index => $paragraph)
                        <p class="font-body text-pretty max-w-prose break-words {{ $index === 0 ? 'text-body-lg text-light-on-surface' : 'text-body-md text-light-on-surface-variant' }}">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                    <div class="bg-light-surface-container-low rounded p-gutter-md flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary">Keterangan Status HKI</span>
                        <p class="font-body text-body-md text-light-on-surface">
                            <strong>{{ $innovation->status }}:</strong> {{ $innovation->statusDescription() }}
                        </p>
                    </div>
                    <div class="bg-light-surface-container-low rounded p-gutter-md flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary">Tautan Permalink</span>
                        <p class="font-mono text-mono-md text-light-on-surface-variant break-all">
                            /katalog/{{ $innovation->slug }}
                        </p>
                    </div>
                </div>
            </div>
        </article>

        @if ($relatedInnovations->isNotEmpty())
            <section class="pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md text-light-primary">Inovasi {{ $innovation->ip_type }} Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($relatedInnovations as $related)
                        <x-innovation-card :innovation="$related" heading-tag="h3" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
