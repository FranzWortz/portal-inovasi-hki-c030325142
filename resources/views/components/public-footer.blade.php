@props([
    'isHome' => false,
])

@php
    $homeAnchor = $isHome ? '' : route('home');
@endphp

<footer class="bg-light-primary text-light-on-primary border-t border-light-primary-container">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg lg:py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
            <span class="font-headline text-headline-sm text-light-on-primary">Pusat Inovasi &amp; HKI — Universitas Nusantara</span>
            <p class="font-body text-body-md text-light-on-primary-container">
                Gedung Riset &amp; Teknologi Lantai 3, Jl. Pendidikan Raya No. 45, Bandung 40132, Jawa Barat.
            </p>
        </div>
        <div class="md:col-span-4 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-primary mb-1">Kontak Resmi</span>
            <span class="font-body text-body-md text-light-on-primary-container break-words">Email: sentra.hki@universitas.ac.id</span>
            <span class="font-body text-body-md text-light-on-primary-container tabular-nums">Telepon: (022) 250-4812</span>
        </div>
        <div class="md:col-span-3 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-primary mb-1">Tautan Cepat</span>
            <a href="{{ route('catalog.index') }}" class="font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors">Katalog Inovasi &amp; HKI</a>
            <a href="{{ $homeAnchor }}#fasilitas" class="font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors">Layanan Sentra HKI</a>
            <a href="{{ route('login') }}" class="font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors">Portal Admin</a>
        </div>
    </div>
</footer>
