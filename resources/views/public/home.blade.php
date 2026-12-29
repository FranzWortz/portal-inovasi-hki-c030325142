@extends('layouts.public')

@section('title', 'Beranda Publik — Portal Pusat Inovasi & HKI')
@section('x_data', 'homeNav()')

@php
    $isHome = true;
    $activeNav = 'beranda';
@endphp

@section('content')
    <section class="bg-light-primary text-light-on-primary">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                        Pusat Inovasi &amp; Hak Kekayaan Intelektual
                    </h1>
                    <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                        Menghubungkan hasil riset sivitas akademika dengan perlindungan hukum HKI dan hilirisasi industri secara transparan, terpadu, dan berkelanjutan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-gutter-md">
                    <a href="{{ route('catalog.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors duration-state-change ease-state-change">
                        <span>Jelajahi Katalog Inovasi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm pt-gutter-sm border-t border-light-primary-container">
                    <div class="bg-light-primary-container rounded p-gutter-md flex items-center justify-between sm:flex-col sm:items-start sm:bg-transparent sm:p-0 gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-primary-container">Total Inovasi</span>
                        <span class="font-headline text-headline-md md:text-headline-lg text-light-on-primary tabular-nums">{{ $stats['total'] }}</span>
                    </div>
                    <div class="bg-light-primary-container rounded p-gutter-md flex items-center justify-between sm:flex-col sm:items-start sm:bg-transparent sm:p-0 gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-primary-container">Paten Granted</span>
                        <span class="font-headline text-headline-md md:text-headline-lg text-light-secondary-container tabular-nums">{{ $stats['granted_patents'] }}</span>
                    </div>
                    <div class="bg-light-primary-container rounded p-gutter-md flex items-center justify-between sm:flex-col sm:items-start sm:bg-transparent sm:p-0 gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-primary-container">Hak Cipta Terdaftar</span>
                        <span class="font-headline text-headline-md md:text-headline-lg text-light-on-primary tabular-nums">{{ $stats['registered_copyrights'] }}</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-lg overflow-hidden border border-light-primary-container shadow-lg">
                    <img src="{{ asset('images/hero_innovation_lab.jpg') }}" alt="Peneliti berkolaborasi di Pusat Inovasi Universitas Nusantara" class="w-full h-48 md:h-80 object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg lg:py-section">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-center">
                <div class="md:col-span-3 flex justify-center md:justify-start">
                    <img src="{{ asset('images/leader_portrait.jpg') }}" alt="Prof. Dr. Ir. Hendrawan Kusuma, M.Sc." class="w-24 h-24 md:w-40 md:h-40 rounded-full object-cover border-2 border-light-secondary">
                </div>
                <div class="md:col-span-9 flex flex-col gap-gutter-sm text-center md:text-left">
                    <span class="font-label text-label-md text-light-secondary">Sambutan Kepala Pusat Inovasi &amp; HKI</span>
                    <blockquote class="font-body text-body-md md:text-body-lg text-light-on-surface text-pretty">
                        “Setiap gagasan riset di kampus memiliki nilai strategis bagi kemajuan bangsa. Melalui pendampingan pendaftaran paten, hak cipta, dan inkubasi bisnis yang sistematis, kami memastikan karya dosen dan mahasiswa terlindungi secara hukum sekaligus siap dimanfaatkan oleh masyarakat dan industri.”
                    </blockquote>
                    <div class="pt-gutter-xs">
                        <p class="font-title text-title-md text-light-primary">Prof. Dr. Ir. Hendrawan Kusuma, M.Sc.</p>
                        <p class="font-body text-body-md text-light-on-surface-variant text-balance">Kepala Lembaga Penelitian, Inovasi, dan Sentra HKI</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg lg:py-section">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md mb-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Katalog Inovasi Terbaru</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Karya riset unggulan yang telah tercatat dalam basis data Sentra HKI.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors shrink-0">
                <span>Lihat Semua Katalog</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($latestInnovations->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($latestInnovations as $item)
                    <x-innovation-card :innovation="$item" heading-tag="h3" />
                @endforeach
            </div>
        @else
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data inovasi yang dipublikasikan.</p>
            </div>
        @endif
    </section>

    <section id="berita" class="bg-light-surface-container-low border-y border-light-outline-variant scroll-mt-20 lg:scroll-mt-24">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg lg:py-section">
            <div class="flex flex-col gap-gutter-xs mb-gutter-lg">
                <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Berita &amp; Pengumuman Terbaru</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Informasi pendampingan paten, hibah hilirisasi, dan agenda inovasi kampus.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                    <img src="{{ asset('images/news_patent_workshop.jpg') }}" alt="Klinik Penulisan Deskripsi Paten" loading="lazy" class="w-full h-40 md:h-44 object-cover">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                        <span class="font-label text-label-md text-light-secondary">12 Mei 2025 · Berita</span>
                        <h3 class="font-headline text-headline-sm text-light-on-surface text-balance">Klinik Penulisan Deskripsi Paten untuk Dosen Peneliti</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Pendampingan intensif penyusunan klaim paten sederhana dan paten biasa bersama konsultan DJKI.</p>
                    </div>
                </article>

                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                    <img src="{{ asset('images/news_incubator_demo.jpg') }}" alt="Demo Day Inkubator Bisnis Teknologi" loading="lazy" class="w-full h-40 md:h-44 object-cover">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                        <span class="font-label text-label-md text-light-secondary">04 Mei 2025 · Kegiatan</span>
                        <h3 class="font-headline text-headline-sm text-light-on-surface text-balance">Demo Day Tenant Inkubator Bisnis Teknologi 2025</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Sebanyak 14 tim startup binaan kampus mempresentasikan purwarupa produk di hadapan mitra industri.</p>
                    </div>
                </article>

                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full">
                    <div class="flex flex-col gap-gutter-md">
                        <span class="font-label text-label-md text-light-primary">Pengumuman Resmi</span>
                        <div class="flex flex-col gap-gutter-md divide-y divide-light-outline-variant">
                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm text-light-secondary">Batas Akhir: 30 Jun 2025</span>
                                <h4 class="font-title text-title-md text-light-on-surface">Pembukaan Insentif Pendaftaran Paten &amp; Hak Cipta Gelombang II</h4>
                            </div>
                            <div class="pt-gutter-md flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm text-light-secondary">22 Mei 2025</span>
                                <h4 class="font-title text-title-md text-light-on-surface">Sosialisasi Skema Lisensi &amp; Komersialisasi Produk Riset</h4>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('catalog.index') }}" class="font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors">Lihat Jadwal Layanan →</a>
                </article>
            </div>
        </div>
    </section>

    <section id="visi-misi" class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg lg:py-section flex flex-col gap-gutter-xl scroll-mt-20 lg:scroll-mt-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Visi &amp; Misi</h2>
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <h3 class="font-title text-title-md text-light-secondary">Visi</h3>
                        <p class="font-body text-body-md text-light-on-surface text-pretty">
                            Menjadi pusat unggulan pengelolaan inovasi dan perlindungan kekayaan intelektual perguruan tinggi yang berdaya saing global pada tahun 2030.
                        </p>
                    </div>
                    <div class="flex flex-col gap-gutter-xs pt-gutter-sm border-t border-light-outline-variant">
                        <h3 class="font-title text-title-md text-light-secondary">Misi</h3>
                        <ul class="list-disc pl-5 flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
                            <li>Memfasilitasi pendaftaran paten, hak cipta, merek, dan desain industri secara cepat dan akurat.</li>
                            <li>Membina startup berbasis riset melalui program inkubasi dan pendampingan bisnis.</li>
                            <li>Memperluas kemitraan hilirisasi teknologi bersama sektor industri dan pemerintah.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Program Studi &amp; Unit Terkait</h2>
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between gap-gutter-sm py-2 border-b border-light-outline-variant">
                        <span class="font-body text-body-md text-light-on-surface">Fakultas Teknik &amp; Rekayasa</span>
                        <span class="font-mono text-mono-md text-light-secondary tabular-nums shrink-0">142 HKI</span>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm py-2 border-b border-light-outline-variant">
                        <span class="font-body text-body-md text-light-on-surface">Fakultas Ilmu Komputer</span>
                        <span class="font-mono text-mono-md text-light-secondary tabular-nums shrink-0">96 HKI</span>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm py-2 border-b border-light-outline-variant">
                        <span class="font-body text-body-md text-light-on-surface">Fakultas Pertanian &amp; Biosains</span>
                        <span class="font-mono text-mono-md text-light-secondary tabular-nums shrink-0">64 HKI</span>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm py-2">
                        <span class="font-body text-body-md text-light-on-surface">Fakultas Seni Rupa &amp; Desain</span>
                        <span class="font-mono text-mono-md text-light-secondary tabular-nums shrink-0">40 HKI</span>
                    </div>
                </div>
            </div>
        </div>

        <div id="fasilitas" class="flex flex-col gap-gutter-md pt-gutter-md scroll-mt-20 lg:scroll-mt-24">
            <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">Fasilitas Pendukung</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm h-full">
                    <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">verified_user</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-primary">Sentra HKI</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Layanan penelusuran paten, konsultasi drafting klaim, serta pengajuan dokumen HKI ke DJKI.</p>
                </article>

                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm h-full">
                    <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">rocket_launch</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-primary">Inkubator Bisnis</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Ruang kerja kolaboratif, mentoring model bisnis, dan akses pendanaan awal bagi tenant startup kampus.</p>
                </article>

                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm h-full">
                    <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">science</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-primary">Ruang Riset Terpadu</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Laboratorium purwarupa cepat, fabrikasi digital, dan pengujian produk lintas disiplin ilmu.</p>
                </article>
            </div>
        </div>
    </section>
@endsection
