<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Golaga Ticketing — Goa Lawa Purbalingga')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-800 antialiased">
    <header class="border-b border-stone-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-900 text-lg font-black text-amber-300">G</span>
                <span>
                    <span class="block text-sm font-bold uppercase tracking-[0.2em] text-emerald-900">Golaga</span>
                    <span class="block text-xs text-stone-500">Ticketing Goa Lawa</span>
                </span>
            </a>

            <nav class="flex items-center gap-2 text-sm font-semibold">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-stone-600 transition hover:bg-stone-100 hover:text-emerald-900">Beranda</a>
                <a href="{{ route('ticketing.products.index') }}" class="rounded-lg px-3 py-2 text-stone-600 transition hover:bg-stone-100 hover:text-emerald-900">Tiket</a>
                <a href="{{ route('ticketing.signin') }}" class="rounded-lg bg-emerald-900 px-4 py-2 text-white transition hover:bg-emerald-800">Masuk Pengelola</a>
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="mx-auto mt-4 max-w-6xl px-4 sm:px-6">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                {{ session('status') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-stone-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-8 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p>&copy; {{ date('Y') }} Golaga Ticketing — Goa Lawa Purbalingga.</p>
            <p>Tiket digital • QR unik • Check-in sekali pakai</p>
        </div>
    </footer>
</body>
</html>
