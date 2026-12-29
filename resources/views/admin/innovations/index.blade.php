@extends('layouts.admin')

@section('title', 'Kelola Data Inovasi — Admin Sentra HKI')

@php
    $hasFilters = $filters['q'] !== '' || $filters['ip_type'] !== 'Semua' || $filters['status'] !== 'Semua';
@endphp

@section('content')
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary">
                Data Inovasi &amp; HKI
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Kelola data karya inovasi, nomor pendaftaran, dan pembaruan status HKI.
            </p>
        </div>

        <a href="{{ route('admin.innovations.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change ease-state-change self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Inovasi</span>
        </a>
    </header>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md">
        <form method="GET" action="{{ route('admin.innovations.index') }}" x-data class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
            <label class="md:col-span-5 flex flex-col gap-gutter-xs min-w-0">
                <span class="font-label text-label-md text-light-on-surface">Cari Judul, Inventor, atau No. HKI</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari judul atau nomor HKI..." class="w-full min-w-0 pl-10 pr-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                </div>
            </label>

            <label class="md:col-span-3 flex flex-col gap-gutter-xs min-w-0">
                <span class="font-label text-label-md text-light-on-surface">Jenis HKI</span>
                <select name="ip_type" @change="$el.form.submit()" class="w-full min-w-0 px-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                    <option value="Semua" @selected($filters['ip_type'] === 'Semua')>Semua</option>
                    @foreach ($ipTypes as $type)
                        <option value="{{ $type }}" @selected($filters['ip_type'] === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </label>

            <label class="md:col-span-2 flex flex-col gap-gutter-xs min-w-0">
                <span class="font-label text-label-md text-light-on-surface">Status HKI</span>
                <select name="status" @change="$el.form.submit()" class="w-full min-w-0 px-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                    <option value="Semua" @selected($filters['status'] === 'Semua')>Semua</option>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption }}" @selected($filters['status'] === $statusOption)>{{ $statusOption }}</option>
                    @endforeach
                </select>
            </label>

            <div class="md:col-span-2 flex items-center gap-gutter-sm">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
                    <span>Filter</span>
                </button>
                @if ($hasFilters)
                    <a href="{{ route('admin.innovations.index') }}" class="shrink-0 font-label text-label-md text-light-secondary hover:text-light-primary">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section aria-label="Daftar inovasi HKI" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
        <div class="px-gutter-md md:px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-headline-sm text-light-primary">Daftar Inovasi</h2>
            <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $innovations->total() }} data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[880px]">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Judul Inovasi</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Inventor</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Jenis HKI</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">No. Pendaftaran</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Tgl Pengajuan</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Status HKI</th>
                        <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($innovations as $item)
                        <tr class="hover:bg-light-surface-container-low transition-colors">
                            <td class="px-gutter-md py-3.5 max-w-xs">
                                <a href="{{ route('admin.innovations.show', $item) }}" class="font-title text-title-md text-light-on-surface hover:text-light-secondary transition-colors line-clamp-2">
                                    {{ $item->title }}
                                </a>
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface-variant max-w-[200px]">
                                <span class="line-clamp-2">{{ $item->inventor }}</span>
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface whitespace-nowrap">{{ $item->ip_type }}</td>
                            <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $item->registration_number ?? '—' }}</td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $item->formattedSubmissionDate() }}</td>
                            <td class="px-gutter-md py-3.5 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.innovations.status', $item) }}" x-data class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" @change="$el.form.submit()" aria-label="Ubah status HKI untuk {{ $item->title }}" class="px-2.5 py-1 rounded-full border border-transparent font-label text-label-sm cursor-pointer focus:border-light-secondary focus:ring-1 focus:ring-light-secondary {{ $item->statusBadgeClasses() }}">
                                        @foreach ($statuses as $statusOption)
                                            <option value="{{ $statusOption }}" class="bg-white text-light-on-surface" @selected($item->status === $statusOption)>{{ $statusOption }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-gutter-md py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.innovations.show', $item) }}" class="px-2 py-1 rounded text-light-secondary hover:bg-light-surface-container font-label text-label-md">Detail</a>
                                    <a href="{{ route('admin.innovations.edit', $item) }}" class="px-2 py-1 rounded text-light-primary hover:bg-light-surface-container font-label text-label-md">Edit</a>
                                    <form method="POST" action="{{ route('admin.innovations.destroy', $item) }}" onsubmit="return confirm('Hapus data inovasi ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded text-light-error hover:bg-light-error-container font-label text-label-md">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-gutter-md py-gutter-xl text-center">
                                <div class="flex flex-col items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">inventory_2</span>
                                    <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada data inovasi yang sesuai dengan filter.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($innovations->hasPages())
            <div class="px-gutter-md md:px-gutter-lg pb-gutter-md">
                {{ $innovations->links('components.pagination') }}
            </div>
        @endif
    </section>
@endsection
