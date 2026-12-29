@props([
    'active' => 'beranda',
    'isHome' => false,
])

@php
    $homeAnchor = $isHome ? '' : route('home');
@endphp

<header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin h-14 lg:h-16 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm text-light-primary min-w-0">
            <div class="w-8 h-9 lg:w-9 lg:h-9 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md lg:text-headline-sm" aria-hidden="true">hub</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-label-lg lg:text-title-md text-light-primary leading-tight truncate">Pusat Inovasi &amp; HKI</span>
                <span class="font-label text-label-sm text-light-on-surface-variant leading-tight truncate">Universitas Nusantara</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
            @if ($isHome)
                <a href="{{ route('home') }}" @click="setActive('beranda')" class="font-label text-label-lg py-1 transition-colors" :class="navLinkClass('beranda')" :aria-current="activeSection === 'beranda' ? 'page' : null">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="font-label text-label-lg text-light-on-surface-variant border-b-2 border-transparent hover:text-light-primary transition-colors py-1">Katalog Inovasi</a>
                <a href="#berita" @click="setActive('berita')" class="font-label text-label-lg py-1 transition-colors" :class="navLinkClass('berita')" :aria-current="activeSection === 'berita' ? 'location' : null">Berita</a>
                <a href="#visi-misi" @click="setActive('visi-misi')" class="font-label text-label-lg py-1 transition-colors" :class="navLinkClass('visi-misi')" :aria-current="activeSection === 'visi-misi' ? 'location' : null">Visi-Misi</a>
                <a href="#fasilitas" @click="setActive('fasilitas')" class="font-label text-label-lg py-1 transition-colors" :class="navLinkClass('fasilitas')" :aria-current="activeSection === 'fasilitas' ? 'location' : null">Fasilitas</a>
            @else
                <a href="{{ route('home') }}" class="font-label text-label-lg py-1 transition-colors {{ $active === 'beranda' ? 'text-light-secondary border-b-2 border-light-secondary' : 'text-light-on-surface-variant hover:text-light-primary border-b-2 border-transparent' }}">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="font-label text-label-lg py-1 transition-colors {{ $active === 'katalog' ? 'text-light-secondary border-b-2 border-light-secondary' : 'text-light-on-surface-variant hover:text-light-primary border-b-2 border-transparent' }}">Katalog Inovasi</a>
                <a href="{{ $homeAnchor }}#berita" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors py-1 border-b-2 border-transparent">Berita</a>
                <a href="{{ $homeAnchor }}#visi-misi" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors py-1 border-b-2 border-transparent">Visi-Misi</a>
                <a href="{{ $homeAnchor }}#fasilitas" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors py-1 border-b-2 border-transparent">Fasilitas</a>
            @endif
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    <span>Dashboard Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                    <span>Login Admin</span>
                </a>
            @endauth
            <button type="button" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()" aria-label="Buka menu navigasi" aria-controls="mobile-menu" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded text-light-on-surface hover:bg-light-surface-container shrink-0">
                <span class="material-symbols-outlined text-headline-md" x-text="menuOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" x-show="menuOpen" x-cloak x-transition.duration.220ms class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-md">
        <nav aria-label="Navigasi mobile" class="flex flex-col gap-gutter-xs">
            @if ($isHome)
                <a href="{{ route('home') }}" @click="setActive('beranda'); close()" class="px-3 py-2.5 rounded font-label text-label-lg" :class="mobileLinkClass('beranda')">Beranda</a>
                <a href="{{ route('catalog.index') }}" @click="close()" class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low">Katalog Inovasi</a>
                <a href="#berita" @click="setActive('berita'); close()" class="px-3 py-2.5 rounded font-label text-label-lg" :class="mobileLinkClass('berita')">Berita</a>
                <a href="#visi-misi" @click="setActive('visi-misi'); close()" class="px-3 py-2.5 rounded font-label text-label-lg" :class="mobileLinkClass('visi-misi')">Visi-Misi</a>
                <a href="#fasilitas" @click="setActive('fasilitas'); close()" class="px-3 py-2.5 rounded font-label text-label-lg" :class="mobileLinkClass('fasilitas')">Fasilitas</a>
            @else
                <a href="{{ route('home') }}" @click="close()" class="px-3 py-2.5 rounded font-label text-label-lg {{ $active === 'beranda' ? 'bg-light-surface-container-low text-light-secondary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">Beranda</a>
                <a href="{{ route('catalog.index') }}" @click="close()" class="px-3 py-2.5 rounded font-label text-label-lg {{ $active === 'katalog' ? 'bg-light-surface-container-low text-light-secondary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">Katalog Inovasi</a>
                <a href="{{ $homeAnchor }}#berita" @click="close()" class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low">Berita</a>
                <a href="{{ $homeAnchor }}#visi-misi" @click="close()" class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low">Visi-Misi</a>
                <a href="{{ $homeAnchor }}#fasilitas" @click="close()" class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low">Fasilitas</a>
            @endif

            @auth
                <a href="{{ route('admin.dashboard') }}" @click="close()" class="mt-2 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" @click="close()" class="mt-2 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg">Login Admin</a>
            @endauth
        </nav>
    </div>
</header>
