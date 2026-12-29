@extends('layouts.admin')

@section('title', 'Dashboard Admin — Kelola Inovasi & HKI')

@php
    $statusMeta = [
        'Draft' => ['icon' => 'edit_note', 'text' => 'text-status-draft', 'desc' => 'Belum diajukan'],
        'Diajukan' => ['icon' => 'pending_actions', 'text' => 'text-status-diajukan', 'desc' => 'Menunggu pemeriksaan'],
        'Terdaftar' => ['icon' => 'assignment_turned_in', 'text' => 'text-status-terdaftar', 'desc' => 'Tercatat resmi'],
        'Granted' => ['icon' => 'verified', 'text' => 'text-status-granted', 'desc' => 'Sertifikat terbit'],
        'Ditolak' => ['icon' => 'cancel', 'text' => 'text-status-ditolak', 'desc' => 'Perlu perbaikan'],
    ];
@endphp

@section('content')
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary">
                Dashboard Inovasi &amp; HKI
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Ringkasan statistik jumlah inovasi berdasarkan status perlindungan HKI.
            </p>
        </div>

        <a href="{{ route('admin.innovations.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change ease-state-change self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Inovasi</span>
        </a>
    </header>

    <section aria-label="Statistik status HKI" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-gutter-md items-stretch">
        <article class="bg-light-primary text-light-on-primary rounded-md p-gutter-lg flex flex-col gap-gutter-xs h-full">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-light-on-primary-container">Total Inovasi</span>
                <span class="material-symbols-outlined text-light-secondary-container text-headline-sm" aria-hidden="true">lightbulb</span>
            </div>
            <p class="font-headline text-headline-lg text-light-on-primary tabular-nums">{{ $totalInnovations }}</p>
            <span class="font-body text-body-md text-light-on-primary-container">Seluruh jenis HKI tercatat</span>
        </article>

        @foreach ($statusStats as $status => $count)
            @php $meta = $statusMeta[$status]; @endphp
            <a href="{{ route('admin.innovations.index', ['status' => $status]) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs h-full hover:border-light-secondary hover:shadow-sm transition-all">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-md {{ $meta['text'] }}">{{ $status }}</span>
                    <span class="material-symbols-outlined {{ $meta['text'] }} text-headline-sm" aria-hidden="true">{{ $meta['icon'] }}</span>
                </div>
                <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $count }}</p>
                <span class="font-body text-body-md text-light-on-surface-variant">{{ $meta['desc'] }}</span>
            </a>
        @endforeach
    </section>

    <section aria-label="Ringkasan konten portal" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-stretch">
        <a href="{{ route('admin.news.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md hover:border-light-secondary hover:shadow-sm transition-all">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">Berita</span>
                <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $contentStats['news'] }}</p>
            </div>
            <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">newspaper</span>
        </a>
        <a href="{{ route('admin.announcements.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md hover:border-light-secondary hover:shadow-sm transition-all">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">Pengumuman</span>
                <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $contentStats['announcements'] }}</p>
            </div>
            <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">campaign</span>
        </a>
        <a href="{{ route('admin.facilities.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md hover:border-light-secondary hover:shadow-sm transition-all">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">Fasilitas</span>
                <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $contentStats['facilities'] }}</p>
            </div>
            <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">apartment</span>
        </a>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-light-primary">Distribusi Jenis HKI</h2>
            <div class="flex flex-col divide-y divide-light-outline-variant">
                @foreach ($ipTypeStats as $type => $count)
                    <a href="{{ route('admin.innovations.index', ['ip_type' => $type]) }}" class="flex items-center justify-between gap-gutter-sm py-3 hover:text-light-secondary transition-colors">
                        <span class="font-body text-body-md text-light-on-surface">{{ $type }}</span>
                        <span class="font-mono text-mono-md text-light-secondary tabular-nums shrink-0">{{ $count }} karya</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden min-w-0">
            <div class="px-gutter-md md:px-gutter-lg py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-headline-sm text-light-primary">Inovasi Terbaru Diperbarui</h2>
                <a href="{{ route('admin.innovations.index') }}" class="font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                    Kelola Semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Judul Inovasi</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Jenis HKI</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($recentInnovations as $item)
                            <tr class="hover:bg-light-surface-container-low transition-colors">
                                <td class="px-gutter-md py-3.5">
                                    <div class="flex flex-col">
                                        <a href="{{ route('admin.innovations.show', $item) }}" class="font-title text-title-md text-light-on-surface hover:text-light-secondary transition-colors">
                                            {{ $item->title }}
                                        </a>
                                        <span class="font-body text-body-md text-light-on-surface-variant">{{ $item->inventor }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface whitespace-nowrap">{{ $item->ip_type }}</td>
                                <td class="px-gutter-md py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$item->status" />
                                </td>
                                <td class="px-gutter-md py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.innovations.edit', $item) }}" class="inline-flex px-2.5 py-1 rounded text-light-primary hover:bg-light-surface-container font-label text-label-md">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
                                    Belum ada data inovasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
