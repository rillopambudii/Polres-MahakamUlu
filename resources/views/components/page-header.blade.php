@props([
    'title' => '',
    'subtitle' => '',
    'badge' => null,
])

{{-- Header halaman dengan aksen elegant shapes (konsisten dgn hero) --}}
<section class="relative isolate overflow-hidden bg-[#030303] text-white">
    <div aria-hidden class="absolute inset-0 bg-gradient-to-br from-indigo-500/[0.05] via-transparent to-rose-500/[0.05] blur-3xl"></div>
    <div aria-hidden class="absolute inset-0 overflow-hidden">
        <x-elegant-shape :width="420" :height="110" :rotate="12" gradient="from-indigo-500/[0.15]" position="left-[-10%] top-[10%]" delay="0.3s" />
        <x-elegant-shape :width="300" :height="80" :rotate="-15" gradient="from-rose-500/[0.15]" position="right-[-4%] bottom-[6%]" delay="0.5s" />
    </div>
    <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 py-16 lg:py-20">
        @if ($badge)
            <span class="fade-up fade-up-1 inline-flex items-center gap-2 rounded-full bg-white/[0.03] px-3 py-1 ring-1 ring-white/10 text-xs tracking-wide text-white/70">
                <span class="h-2 w-2 rounded-full bg-rose-500/80"></span> {{ $badge }}
            </span>
        @endif
        <h1 class="fade-up fade-up-2 mt-5 font-serif text-3xl md:text-5xl font-bold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-300 via-white/90 to-rose-300">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="fade-up fade-up-3 mt-4 max-w-2xl text-white/50 md:text-lg font-light">{{ $subtitle }}</p>
        @endif
    </div>
    <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-[#030303] via-transparent to-[#030303]/70 pointer-events-none"></div>
</section>
