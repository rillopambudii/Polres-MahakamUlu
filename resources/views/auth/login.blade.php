<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#030303] text-white font-sans antialiased">
<div class="relative isolate min-h-full flex items-center justify-center overflow-hidden px-4">
    {{-- Wash + floating shapes (warna persis referensi HeroGeometric) --}}
    <div aria-hidden class="absolute inset-0 bg-gradient-to-br from-indigo-500/[0.05] via-transparent to-rose-500/[0.05] blur-3xl"></div>
    <div aria-hidden class="absolute inset-0 overflow-hidden">
        <x-elegant-shape :width="420" :height="110" :rotate="14"  gradient="from-indigo-500/[0.15]" position="left-[-12%] top-[14%]" delay="0.3s" />
        <x-elegant-shape :width="320" :height="90"  :rotate="-18" gradient="from-rose-500/[0.15]"   position="right-[-8%] bottom-[12%]" delay="0.5s" />
        <x-elegant-shape :width="180" :height="50"  :rotate="-10" gradient="from-violet-500/[0.15]" position="left-[8%] bottom-[8%]" delay="0.4s" />
    </div>
    <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-[#030303] via-transparent to-[#030303]/70 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-sm fade-up fade-up-1">
        <div class="text-center mb-8">
            <x-site-logo class="h-16 w-16 mx-auto mb-4" fallback="bg-white" />
            <h1 class="font-serif text-2xl font-semibold bg-clip-text text-transparent bg-gradient-to-r from-indigo-300 via-white/90 to-rose-300">POLRES MAHULU</h1>
            <p class="text-sm text-white/60 mt-1">Masuk ke panel redaksi</p>
        </div>

        <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 backdrop-blur p-6">
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-500/10 ring-1 ring-red-500/30 px-3 py-2 text-sm text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-white/70 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg bg-white/5 ring-1 ring-white/15 px-3 py-2 text-sm placeholder-white/30 focus:outline-none focus:ring-brand-500"
                           placeholder="nama@instansi.go.id">
                </div>
                <div>
                    <label class="block text-xs font-medium text-white/70 mb-1">Kata Sandi</label>
                    <input type="password" name="password" required
                           class="w-full rounded-lg bg-white/5 ring-1 ring-white/15 px-3 py-2 text-sm placeholder-white/30 focus:outline-none focus:ring-brand-500"
                           placeholder="••••••••">
                </div>
                <label class="flex items-center gap-2 text-xs text-white/60">
                    <input type="checkbox" name="remember" class="rounded border-white/20 bg-white/5">
                    Ingat saya
                </label>
                <button type="submit"
                        class="w-full rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-black transition hover:bg-white/90">
                    Masuk
                </button>
            </form>
        </div>
        <p class="text-center text-xs text-white/40 mt-6">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </p>
    </div>
</div>
</body>
</html>
