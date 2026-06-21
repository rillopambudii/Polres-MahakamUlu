@props([
    'title' => null,
    'description' => null,
    'article' => null,
])

@php
    // Menu navigasi instansi
    $isActive = fn ($pattern) => request()->is($pattern);
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo :title="$title" :description="$description" :article="$article" />
    <link rel="alternate" type="application/rss+xml" title="{{ config('app.name') }}" href="{{ route('berita.rss') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-white text-ink font-sans antialiased flex flex-col">
    {{-- Top bar --}}
    <header x-data="{ open: false, scrolled: false }"
            @scroll.window="scrolled = window.scrollY > 10"
            class="sticky top-0 z-40 border-b transition-colors duration-300"
            :class="scrolled ? 'bg-white/90 backdrop-blur border-gray-200' : 'bg-white border-transparent'">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('berita.index') }}" class="flex items-center gap-2.5 shrink-0">
                    <x-site-logo class="h-9 w-9" />
                    <span class="font-serif text-xl font-semibold tracking-tight">{{ config('app.name') }}</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium text-gray-600">
                    {{-- Home ▾ --}}
                    <div class="relative" x-data="{ o: false }" @mouseenter="o = true" @mouseleave="o = false">
                        <button class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-ink hover:bg-gray-50 transition">
                            Home
                            <svg class="h-3.5 w-3.5 opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                        <div x-show="o" x-transition.opacity style="display:none"
                             class="absolute left-0 mt-1 w-60 rounded-xl bg-white ring-1 ring-gray-200 shadow-lg py-1.5 z-50">
                            <a href="{{ url('/') }}" class="block px-4 py-2 hover:bg-gray-50 hover:text-ink">Beranda</a>
                            <a href="{{ route('pelayanan') }}" class="block px-4 py-2 hover:bg-gray-50 hover:text-ink">Pelayanan Kepolisian</a>
                        </div>
                    </div>

                    {{-- Profil ▾ --}}
                    <div class="relative" x-data="{ o: false }" @mouseenter="o = true" @mouseleave="o = false">
                        <button class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-ink hover:bg-gray-50 transition">
                            Profil
                            <svg class="h-3.5 w-3.5 opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                        <div x-show="o" x-transition.opacity style="display:none"
                             class="absolute left-0 mt-1 w-56 rounded-xl bg-white ring-1 ring-gray-200 shadow-lg py-1.5 z-50">
                            <a href="{{ route('profil.visi-misi') }}" class="block px-4 py-2 hover:bg-gray-50 hover:text-ink">Visi & Misi</a>
                            <a href="{{ route('profil.pejabat') }}" class="block px-4 py-2 hover:bg-gray-50 hover:text-ink">Pejabat Utama</a>
                        </div>
                    </div>

                    <a href="{{ route('berita.index') }}" @class(['px-3 py-2 rounded-lg hover:text-ink hover:bg-gray-50 transition', 'text-ink' => $isActive('berita*')])>Portal Berita</a>
                    <a href="{{ route('galeri') }}" @class(['px-3 py-2 rounded-lg hover:text-ink hover:bg-gray-50 transition', 'text-ink' => $isActive('galeri')])>Galeri</a>
                </nav>

                <div class="flex items-center gap-3">
                    <form action="{{ route('berita.search') }}" method="GET" class="hidden sm:flex items-center">
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita…"
                               class="w-36 lg:w-56 rounded-full border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </form>

                    {{-- Tombol teks: Admin & Keluar (hanya saat login), Masuk (tamu) --}}
                    @auth
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden sm:inline-flex items-center text-sm font-medium text-gray-600 hover:text-ink transition">
                            Admin
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit"
                                    class="text-sm font-medium text-gray-600 hover:text-red-600 transition">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="hidden sm:inline-flex items-center text-sm font-medium text-gray-600 hover:text-ink transition">
                            Masuk
                        </a>
                    @endauth
                </div>

                <button @click="open = !open" class="md:hidden p-2 -mr-2" aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                </button>
            </div>

            {{-- Mobile menu --}}
            <div x-show="open" x-transition class="md:hidden pb-4" style="display:none">
                <div class="flex flex-col text-sm">
                    <span class="px-1 pt-2 pb-1 text-xs uppercase tracking-wide text-gray-400">Home</span>
                    <a href="{{ url('/') }}" class="py-2 pl-3 text-gray-700 hover:text-ink">Beranda</a>
                    <a href="{{ route('pelayanan') }}" class="py-2 pl-3 text-gray-700 hover:text-ink">Pelayanan Kepolisian</a>

                    <span class="px-1 pt-3 pb-1 text-xs uppercase tracking-wide text-gray-400">Profil</span>
                    <a href="{{ route('profil.visi-misi') }}" class="py-2 pl-3 text-gray-700 hover:text-ink">Visi & Misi</a>
                    <a href="{{ route('profil.pejabat') }}" class="py-2 pl-3 text-gray-700 hover:text-ink">Pejabat Utama</a>

                    <span class="px-1 pt-3 pb-1 text-xs uppercase tracking-wide text-gray-400">Lainnya</span>
                    <a href="{{ route('berita.index') }}" class="py-2 pl-3 text-gray-700 hover:text-ink">Portal Berita</a>
                    <a href="{{ route('galeri') }}" class="py-2 pl-3 text-gray-700 hover:text-ink">Galeri</a>
                </div>
                <form action="{{ route('berita.search') }}" method="GET" class="mt-3">
                    <input type="search" name="q" placeholder="Cari berita…" class="w-full rounded-full border-gray-300 text-sm">
                </form>

                <div class="flex flex-col text-sm mt-3 border-t border-gray-100 pt-2">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="py-2 pl-3 font-medium text-gray-700 hover:text-ink">Admin</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="py-2 pl-3 font-medium text-red-600">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="py-2 pl-3 font-medium text-gray-700 hover:text-ink">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-20 border-t border-gray-200 bg-gray-50">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-500">
            <div class="flex items-center gap-2">
                <x-site-logo class="h-6 w-6" />
                <span class="font-serif font-semibold text-ink">{{ config('app.name') }}</span>
            </div>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Seluruh hak cipta dilindungi.</p>
            <a href="{{ route('berita.rss') }}" class="hover:text-ink">RSS</a>
        </div>
    </footer>
</body>
</html>
