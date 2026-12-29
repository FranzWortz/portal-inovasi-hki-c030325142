<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Pusat Inovasi &amp; HKI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased overflow-x-hidden">
    <main class="min-h-screen flex flex-col items-center justify-center p-gutter-md md:p-gutter-lg">
        <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg md:p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
            <header class="flex flex-col items-center text-center gap-gutter-sm">
                <a href="{{ route('home') }}" class="w-12 h-12 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center hover:bg-light-secondary transition-colors">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">hub</span>
                </a>
                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-headline text-headline-md text-light-primary">Login Admin</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">Portal Pusat Inovasi &amp; HKI - Universitas Nusantara</p>
                </div>
            </header>

            @if ($errors->any())
                <div role="alert" class="bg-light-error-container text-light-on-error-container rounded px-gutter-md py-3 flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <div class="flex flex-col gap-1">
                        @foreach ($errors->all() as $error)
                            <p class="font-body text-body-md text-balance">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md">
                @csrf

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Email</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">mail</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@universitas.ac.id"
                            autocomplete="username"
                            required
                            autofocus
                            class="w-full pl-10 pr-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
                        >
                    </div>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Password</span>
                    <div class="relative flex items-center" x-data="{ visible: false }">
                        <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">lock</span>
                        <input
                            :type="visible ? 'text' : 'password'"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                            class="w-full pl-10 pr-10 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
                        >
                        <button type="button" @click="visible = !visible" aria-label="Tampilkan atau sembunyikan password" class="absolute right-2.5 text-light-on-surface-variant hover:text-light-on-surface">
                            <span class="material-symbols-outlined text-title-md" x-text="visible ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </label>

                <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="w-4 h-4 rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary">
                    <span class="font-body text-body-md text-light-on-surface-variant">Ingat sesi saya</span>
                </label>

                <button type="submit" class="mt-1 w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change ease-state-change">
                    <span>Masuk</span>
                </button>
            </form>

            <div class="pt-gutter-sm border-t border-light-outline-variant">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda Publik</span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
