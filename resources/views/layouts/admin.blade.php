<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    @livewireStyles
</head>
@php
    // Menu sidebar: [route, label, permission, ikon-svg-path]
    $nav = [
        ['admin.dashboard', 'Dashboard', null, 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25A2.25 2.25 0 0 1 13.5 8.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z'],
        ['admin.articles.index', 'Artikel', 'articles.viewAny', 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z'],
        ['admin.comments.index', 'Komentar', 'comments.moderate', 'M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z'],
        ['admin.categories.index', 'Kategori', 'categories.manage', 'M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z'],
        ['admin.tags.index', 'Tag', 'tags.manage', 'M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5'],
        ['admin.profil.visi-misi', 'Visi & Misi', 'content.manage', 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z'],
        ['admin.officials.index', 'Pejabat Utama', 'content.manage', 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
        ['admin.galleries.index', 'Galeri', 'content.manage', 'm2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 4.5h16.5a.75.75 0 0 1 .75.75v13.5a.75.75 0 0 1-.75.75H3.75a.75.75 0 0 1-.75-.75V5.25a.75.75 0 0 1 .75-.75Z'],
        ['admin.audit-logs', 'Audit Log', 'audit.view', 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z'],
    ];

    $user = auth()->user();
    $roleLabel = $user->getRoleNames()->map(fn ($r) => str($r)->headline())->join(', ');
@endphp

@php
    // Partial markup link nav (dipakai sidebar desktop & drawer mobile)
@endphp

<body class="h-full bg-gray-50 text-gray-900 font-sans antialiased" x-data="{ mobileNav: false }">
<div class="min-h-full lg:flex">
    {{-- ============ Sidebar (desktop) ============ --}}
    <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-[#0b0d12] text-white overflow-hidden">
        {{-- Aksen gradient halus --}}
        <div aria-hidden class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-indigo-500/10 to-transparent pointer-events-none"></div>

        <div class="relative flex items-center gap-2.5 px-5 h-16 border-b border-white/10">
            <x-site-logo class="h-9 w-9" fallback="bg-white" />
            <div class="leading-tight">
                <div class="font-serif text-base font-semibold tracking-tight">{{ config('app.name') }}</div>
                <div class="text-[10px] uppercase tracking-wider text-white/40">Panel Redaksi</div>
            </div>
        </div>

        <nav class="relative flex-1 px-3 py-5 space-y-1 text-sm overflow-y-auto">
            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-wider text-white/30">Menu</p>
            @foreach ($nav as [$route, $label, $perm, $icon])
                @if (! $perm || $user->can($perm))
                    @php $active = request()->routeIs($route); @endphp
                    <a href="{{ route($route) }}"
                       @class([
                           'group relative flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition',
                           'bg-white/10 text-white' => $active,
                           'text-white/60 hover:bg-white/5 hover:text-white' => ! $active,
                       ])>
                        @if ($active)
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-6 w-1 rounded-r bg-amber-400"></span>
                        @endif
                        <svg @class(['h-5 w-5 shrink-0', 'text-amber-400' => $active, 'text-white/50 group-hover:text-white/80' => ! $active])
                             fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                    </a>
                @endif
            @endforeach
        </nav>

        {{-- User + logout --}}
        <div class="relative border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 shrink-0 rounded-full bg-gradient-to-br from-indigo-400 to-rose-400 grid place-items-center text-sm font-semibold text-white">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-medium truncate">{{ $user->name }}</div>
                    <div class="text-xs text-white/40 truncate">{{ $roleLabel }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button title="Keluar" class="p-1.5 rounded-lg text-white/50 hover:text-red-400 hover:bg-white/5 transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ============ Main ============ --}}
    <div class="lg:pl-64 flex-1">
        {{-- Header mobile --}}
        <header class="lg:hidden sticky top-0 z-30 flex items-center justify-between h-16 px-4 bg-[#0b0d12] text-white">
            <div class="flex items-center gap-2">
                <x-site-logo class="h-7 w-7" fallback="bg-white" />
                <span class="font-serif font-semibold">{{ config('app.name') }}</span>
            </div>
            <button @click="mobileNav = !mobileNav" class="p-2 -mr-2" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
            </button>
        </header>

        {{-- Drawer mobile --}}
        <div x-show="mobileNav" x-transition x-cloak class="lg:hidden bg-[#0b0d12] text-white px-3 py-3 space-y-1 text-sm">
            @foreach ($nav as [$route, $label, $perm, $icon])
                @if (! $perm || $user->can($perm))
                    <a href="{{ route($route) }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium',
                           'bg-white/10 text-white' => request()->routeIs($route),
                           'text-white/70 hover:bg-white/5' => ! request()->routeIs($route),
                       ])>
                        <svg class="h-5 w-5 shrink-0 text-white/60" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" /></svg>
                        {{ $label }}
                    </a>
                @endif
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="pt-1">
                @csrf
                <button class="flex w-full items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-red-400 hover:bg-white/5">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                    Keluar
                </button>
            </form>
        </div>

        <main class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
@livewireScripts
</body>
</html>
