@extends('layouts.admin')

@section('title', 'Kelola Berita - Admin Sentra HKI')

@php $hasFilters = $filters['q'] !== ''; @endphp

@section('content')
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-primary">Berita</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola berita dan kegiatan portal inovasi & HKI.</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change ease-state-change self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Berita</span>
        </a>
    </header>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md">
        <form method="GET" action="{{ route('admin.news.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
            <label class="md:col-span-9 flex flex-col gap-gutter-xs min-w-0">
                <span class="font-label text-label-md text-light-on-surface">Cari Judul atau Isi Berita</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari berita..." class="w-full min-w-0 pl-10 pr-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                </div>
            </label>
            <div class="md:col-span-3 flex items-center gap-gutter-sm">
                <button type="submit" class="w-full inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">Cari</button>
                @if ($hasFilters)
                    <a href="{{ route('admin.news.index') }}" class="shrink-0 font-label text-label-md text-light-secondary hover:text-light-primary">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section aria-label="Daftar berita" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
        <div class="px-gutter-md md:px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-headline-sm text-light-primary">Daftar Berita</h2>
            <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $news->total() }} data</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Slug</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Tanggal Terbit</th>
                        <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($news as $item)
                        <tr class="hover:bg-light-surface-container-low transition-colors">
                            <td class="px-gutter-md py-3.5 max-w-sm">
                                <a href="{{ route('admin.news.show', $item) }}" class="font-title text-title-md text-light-on-surface hover:text-light-secondary transition-colors line-clamp-2">{{ $item->title }}</a>
                            </td>
                            <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ \Illuminate\Support\Str::limit($item->slug, 28) }}</td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $item->formattedPublishedDate() }}</td>
                            <td class="px-gutter-md py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="px-2 py-1 rounded text-light-primary hover:bg-light-surface-container font-label text-label-md">Edit</a>
                                    <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded text-light-error hover:bg-light-error-container font-label text-label-md">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-md py-gutter-xl text-center">
                                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data berita.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($news->hasPages())
            <div class="px-gutter-md md:px-gutter-lg pb-gutter-md">{{ $news->links('components.pagination') }}</div>
        @endif
    </section>
@endsection
