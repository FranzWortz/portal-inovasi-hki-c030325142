<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin — Portal Pusat Inovasi & HKI')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased overflow-x-hidden">
    <div class="min-h-screen flex flex-col lg:flex-row w-full" x-data="navMenu()">
        <aside class="lg:w-64 bg-light-primary text-light-on-primary shrink-0 flex flex-col justify-between">
            <div>
                <div class="h-16 px-gutter-md lg:px-gutter-lg flex items-center justify-between border-b border-light-primary-container">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm min-w-0">
                        <span class="material-symbols-outlined text-headline-sm text-light-secondary-container shrink-0" aria-hidden="true">hub</span>
                        <span class="font-headline text-title-md text-light-on-primary truncate">Admin Sentra HKI</span>
                    </a>
                    <button type="button" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()" aria-label="Buka menu admin" aria-controls="admin-nav" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded hover:bg-light-primary-container shrink-0">
                        <span class="material-symbols-outlined text-headline-sm" x-text="menuOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                    </button>
                </div>

                <nav id="admin-nav" aria-label="Menu admin" :class="menuOpen ? 'flex' : 'hidden lg:flex'" class="flex-col gap-gutter-xs p-gutter-md">
                    <a href="{{ route('admin.dashboard') }}" @click="close()" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded font-label text-label-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-light-secondary text-light-on-secondary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.innovations.index') }}" @click="close()" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded font-label text-label-lg transition-colors {{ request()->routeIs('admin.innovations.*') ? 'bg-light-secondary text-light-on-secondary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span>
                        <span>Data Inovasi</span>
                    </a>
                    <a href="{{ route('admin.news.index') }}" @click="close()" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded font-label text-label-lg transition-colors {{ request()->routeIs('admin.news.*') ? 'bg-light-secondary text-light-on-secondary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">newspaper</span>
                        <span>Berita</span>
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" @click="close()" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded font-label text-label-lg transition-colors {{ request()->routeIs('admin.announcements.*') ? 'bg-light-secondary text-light-on-secondary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
                        <span>Pengumuman</span>
                    </a>
                    <a href="{{ route('admin.facilities.index') }}" @click="close()" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded font-label text-label-lg transition-colors {{ request()->routeIs('admin.facilities.*') ? 'bg-light-secondary text-light-on-secondary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">apartment</span>
                        <span>Fasilitas</span>
                    </a>
                    <a href="{{ route('catalog.index') }}" target="_blank" rel="noopener noreferrer" @click="close()" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary font-label text-label-lg transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                        <span>Lihat Portal Publik</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-gutter-xs mt-gutter-xs border-t border-light-primary-container">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary font-label text-label-lg transition-colors text-left">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </nav>
            </div>

            @php
                $userName = auth()->user()?->name ?? 'Admin HKI';
                $userEmail = auth()->user()?->email ?? '';
                $initials = collect(explode(' ', $userName))->filter()->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->take(2)->implode('');
            @endphp
            <div class="hidden lg:flex items-center gap-gutter-sm p-gutter-md border-t border-light-primary-container min-w-0">
                <div class="w-9 h-9 rounded-full bg-light-primary-container flex items-center justify-center font-label text-label-md text-light-on-primary-container shrink-0">
                    {{ $initials ?: 'AH' }}
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label text-label-md text-light-on-primary truncate">{{ $userName }}</span>
                    <span class="font-body text-label-sm text-light-on-primary-container truncate">{{ $userEmail }}</span>
                </div>
            </div>
        </aside>

        <main class="flex-1 min-w-0 p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-lg">
            @if (session('success'))
                <div role="status" x-data="{ open: true }" x-show="open" class="bg-status-granted-bg text-status-granted border border-status-granted/20 rounded-md px-gutter-md py-3 flex items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm min-w-0">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md break-words">{{ session('success') }}</p>
                    </div>
                    <button type="button" @click="open = false" aria-label="Tutup pesan" class="shrink-0 hover:opacity-70">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" x-data="{ open: true }" x-show="open" class="bg-light-error-container text-light-on-error-container rounded-md px-gutter-md py-3 flex items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm min-w-0">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                        <p class="font-body text-body-md break-words">{{ session('error') }}</p>
                    </div>
                    <button type="button" @click="open = false" aria-label="Tutup pesan" class="shrink-0 hover:opacity-70">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
