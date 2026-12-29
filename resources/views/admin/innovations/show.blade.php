@extends('layouts.admin')

@section('title', $innovation->title . ' — Admin Sentra HKI')

@section('content')
    <header class="flex flex-col sm:flex-row sm:items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
            <a href="{{ route('admin.innovations.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary self-start mb-1">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Inovasi</span>
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-label text-label-md text-light-secondary">{{ $innovation->ip_type }}</span>
                <x-status-badge :status="$innovation->status" />
            </div>
            <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary break-words">
                {{ $innovation->title }}
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
            <a href="{{ route('catalog.show', $innovation->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-md hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                <span>Lihat Publik</span>
            </a>
            <a href="{{ route('admin.innovations.edit', $innovation) }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary font-label text-label-md hover:bg-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                <span>Edit</span>
            </a>
            <form method="POST" action="{{ route('admin.innovations.destroy', $innovation) }}" onsubmit="return confirm('Hapus data inovasi ini secara permanen?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-error-container text-light-on-error-container font-label text-label-md hover:opacity-90">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                    <span>Hapus</span>
                </button>
            </form>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-5 flex flex-col gap-gutter-lg min-w-0">
            <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                <img src="{{ $innovation->image_url }}" alt="{{ $innovation->title }}" class="w-full h-56 md:h-72 object-cover bg-light-surface-container">
            </div>

            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-sm text-light-primary">Ubah Status HKI Cepat</h2>
                <form method="POST" action="{{ route('admin.innovations.status', $innovation) }}" class="flex flex-col sm:flex-row gap-gutter-sm">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="flex-1 min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected($innovation->status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-secondary transition-colors shrink-0">
                        Perbarui
                    </button>
                </form>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    {{ $innovation->statusDescription() }}
                </p>
            </div>
        </div>

        <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-lg min-w-0">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pb-gutter-lg border-b border-light-outline-variant">
                <div class="flex flex-col gap-1">
                    <dt class="font-label text-label-md text-light-on-surface-variant">Inventor</dt>
                    <dd class="font-body text-body-md text-light-on-surface break-words">{{ $innovation->inventor }}</dd>
                </div>
                <div class="flex flex-col gap-1">
                    <dt class="font-label text-label-md text-light-on-surface-variant">Nomor Pendaftaran</dt>
                    <dd class="font-mono text-mono-md text-light-primary tabular-nums break-all">{{ $innovation->registration_number ?? '—' }}</dd>
                </div>
                <div class="flex flex-col gap-1">
                    <dt class="font-label text-label-md text-light-on-surface-variant">Tanggal Pengajuan</dt>
                    <dd class="font-body text-body-md text-light-on-surface tabular-nums">{{ $innovation->formattedSubmissionDate() }}</dd>
                </div>
                <div class="flex flex-col gap-1">
                    <dt class="font-label text-label-md text-light-on-surface-variant">Slug URL</dt>
                    <dd class="font-mono text-mono-md text-light-on-surface-variant break-all">{{ $innovation->slug }}</dd>
                </div>
            </dl>

            <div class="flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-sm text-light-primary">Ringkasan Inovasi</h2>
                @foreach ($innovation->summaryParagraphs() as $paragraph)
                    <p class="font-body text-body-md text-light-on-surface text-pretty break-words">{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </div>
@endsection
