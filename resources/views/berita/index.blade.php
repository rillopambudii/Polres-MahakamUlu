<x-public-layout :title="'Berita Terkini'" :description="'Portal berita resmi POLRES MAHULU — informasi terbaru, terpercaya, dan terverifikasi.'">

    {{-- ============ HERO (referensi: PixelHero — pixel ripple canvas + glass title) ============ --}}
    {{-- Diterjemahkan ke Blade+Tailwind+Alpine (tanpa React). Palet Polri: biru + emas. --}}
    @php $heroImg = $featured?->imageUrl(); @endphp
    <section class="relative isolate overflow-hidden bg-[#030712] text-white">
        {{-- Background: pixel ripple canvas (vanilla JS) --}}
        <div aria-hidden class="absolute inset-0 z-0 pointer-events-none">
            <div data-pixel-canvas
                 data-gap="6"
                 data-speed="65"
                 data-delay="0.15"
                 data-colors="rgba(148,163,184,0.55); rgba(148,163,184,0.4); rgba(148,163,184,0.55); rgba(107,140,255,0.9); rgba(224,184,77,0.9)"></div>
            {{-- Vignette radial: pixel memudar ke tengah agar teks terbaca --}}
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_0%,#030712_85%)] opacity-90"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 py-20 lg:py-28">
            {{-- Teks sambutan — full width, rata tengah --}}
            <div class="text-center max-w-3xl mx-auto">
                <span class="fade-up fade-up-1 inline-flex items-center gap-2 rounded-full bg-white/[0.03] px-3 py-1 ring-1 ring-white/10 text-xs tracking-wide text-white/70">
                    <span class="h-2 w-2 rounded-full bg-accent shadow-[0_0_8px] shadow-accent/60"></span>
                    POLRES MAHULU · Portal Berita Resmi
                </span>

                {{-- Judul glass shimmer: baris-1 serif italic + baris-2 sans extrabold --}}
                <h1 class="fade-up fade-up-2 glass-title mt-6 flex flex-col items-center justify-center gap-y-1 leading-tight text-3xl sm:text-5xl md:text-6xl">
                    <span class="font-serif italic font-medium">Selamat Datang di</span>
                    <span class="font-sans font-extrabold tracking-tight">Polres Mahakam Ulu</span>
                </h1>

                <p class="fade-up fade-up-3 mt-7 mx-auto max-w-2xl text-white/60 md:text-lg font-light leading-relaxed">
                    Informasi Resmi, Profil &amp; Berita Kepolisian Kabupaten Mahulu.
                </p>
                <div class="fade-up fade-up-4 mt-9 flex flex-wrap items-center justify-center gap-3">
                    <a href="#terbaru"
                       class="group inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-white to-white/85 px-7 text-sm font-semibold text-[#030712] shadow-[inset_0_1px_1px_rgba(255,255,255,0.5),0_8px_24px_rgba(0,0,0,0.35)] ring-1 ring-white/30 transition-transform duration-200 hover:scale-[1.02] active:scale-[0.98]">
                        Lihat Berita Terbaru
                        <svg class="h-4 w-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('pelayanan') }}"
                       class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-white/[0.08] to-white/[0.04] px-7 text-sm font-semibold text-white/90 ring-1 ring-white/15 backdrop-blur-md transition-transform duration-200 hover:scale-[1.02] active:scale-[0.98]">
                        Pelayanan Kepolisian
                    </a>
                </div>
            </div>

            {{-- Card Berita Utama — di bawah sambutan, melebar --}}
            @if ($featured)
                <div class="fade-up fade-up-4 mt-14 max-w-4xl mx-auto">
                    <a href="{{ $featured->publicUrl() }}" class="group grid sm:grid-cols-2 overflow-hidden rounded-2xl ring-1 ring-white/10 bg-white/5 backdrop-blur-sm shadow-2xl transition hover:ring-white/20">
                        <div class="aspect-video sm:aspect-auto bg-white/5 overflow-hidden">
                            @if ($heroImg)
                                <img src="{{ $heroImg }}" alt="{{ $featured->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @endif
                        </div>
                        <div class="p-6 sm:p-8 flex flex-col justify-center">
                            <span class="text-[11px] uppercase tracking-wider text-amber-300/90">Berita Utama</span>
                            <h2 class="mt-2 font-serif text-xl md:text-2xl font-semibold text-white leading-snug">{{ $featured->title }}</h2>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 group-hover:text-white transition">
                                Baca selengkapnya
                                <svg class="h-4 w-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </span>
                        </div>
                    </a>
                </div>
            @endif
        </div>

        {{-- Vignette atas-bawah ke #030712 --}}
        <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-[#030712] via-transparent to-[#030712]/80 pointer-events-none"></div>
    </section>

    {{-- ============ CONTENT ============ --}}
    <div id="terbaru" class="mx-auto max-w-6xl px-4 sm:px-6 py-12 lg:py-16 scroll-mt-20">
        <div class="grid lg:grid-cols-3 gap-10">
            {{-- Latest (asimetris: 1 besar + grid) --}}
            <div class="lg:col-span-2">
                <div class="flex items-baseline justify-between mb-6">
                    <h2 class="font-serif text-2xl font-semibold">Terbaru</h2>
                    <div class="h-px flex-1 mx-4 bg-gray-200"></div>
                </div>

                @if ($latest->isNotEmpty())
                    <div class="grid sm:grid-cols-2 gap-x-6 gap-y-8">
                        @foreach ($latest as $i => $article)
                            <x-article-card :article="$article" class="{{ $i === 0 ? 'sm:col-span-2' : '' }}" />
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Belum ada berita" message="Berita akan tampil di sini setelah dipublikasikan." />
                @endif
            </div>

            {{-- Sidebar populer --}}
            <aside class="lg:col-span-1">
                <div class="sticky top-20">
                    <div class="flex items-center gap-2 mb-5">
                        <h2 class="font-serif text-xl font-semibold">Populer</h2>
                        <span class="text-xs text-gray-400">7 hari terakhir</span>
                    </div>
                    @if ($popular->isNotEmpty())
                        <ol class="space-y-5">
                            @foreach ($popular as $i => $article)
                                <li class="flex gap-4">
                                    <span class="font-serif text-2xl font-bold text-gray-200 w-8 shrink-0">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="min-w-0">
                                        <x-category-badge :category="$article->category" />
                                        <h3 class="mt-1 font-medium leading-snug">
                                            <a href="{{ $article->publicUrl() }}" class="hover:text-brand-600 transition">{{ $article->title }}</a>
                                        </h3>
                                        <p class="mt-1 text-xs text-gray-400">{{ $article->view_count }} kali dibaca</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="text-sm text-gray-400">Belum ada artikel populer.</p>
                    @endif

                    {{-- Kategori --}}
                    <div class="mt-10">
                        <h2 class="font-serif text-xl font-semibold mb-4">Kategori</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($categories as $cat)
                                <x-category-badge :category="$cat" />
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-public-layout>
