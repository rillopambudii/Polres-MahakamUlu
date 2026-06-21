<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-ink text-white font-sans antialiased">
<div class="relative isolate min-h-full grid place-items-center overflow-hidden px-6 text-center">
    <div aria-hidden class="absolute inset-0 -z-10" style="
        background-image: radial-gradient(70% 55% at 50% 35%, rgba(43,89,255,0.25) 0%, rgba(11,13,18,0) 60%);
        background-color:#0b0d12;"></div>

    <div class="animate-fade-in-up max-w-md">
        <div class="font-serif text-7xl font-bold tracking-tight text-white/90">@yield('code')</div>
        <h1 class="mt-4 font-serif text-2xl font-semibold">@yield('title')</h1>
        <p class="mt-2 text-white/60">@yield('message')</p>
        <a href="{{ url('/berita') }}"
           class="mt-8 inline-flex rounded-full bg-white px-6 py-3 text-sm font-semibold text-black transition hover:bg-white/90">
            Kembali ke Beranda
        </a>
    </div>
</div>
</body>
</html>
