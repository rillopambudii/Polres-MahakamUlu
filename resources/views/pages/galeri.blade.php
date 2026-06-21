<x-public-layout :title="'Galeri'" :description="'Dokumentasi kegiatan Polres Mahakam Ulu'">
    @php
        $items = \App\Models\Gallery::latest('taken_at')->latest('id')->paginate(12);
    @endphp

    <x-page-header
        badge="Dokumentasi"
        title="Galeri"
        subtitle="Dokumentasi foto kegiatan Polres Mahakam Ulu." />

    <div class="mx-auto max-w-6xl px-4 sm:px-6 py-12 lg:py-16"
         x-data="{ open: false, img: '', title: '', desc: '' }">
        @if ($items->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($items as $g)
                    <button type="button"
                            @click="open = true; img = '{{ $g->photoUrl() }}'; title = @js($g->title); desc = @js($g->description)"
                            class="group text-left">
                        <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-gray-100 ring-1 ring-gray-200">
                            <img src="{{ $g->photoUrl() }}" alt="{{ $g->title }}" loading="lazy"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                            <div class="absolute bottom-0 inset-x-0 p-3 text-white translate-y-2 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition">
                                <div class="text-sm font-medium line-clamp-1">{{ $g->title }}</div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-sm font-medium leading-snug line-clamp-1">{{ $g->title }}</div>
                            @if ($g->taken_at)
                                <div class="text-xs text-gray-400">{{ $g->taken_at->translatedFormat('d M Y') }}</div>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="mt-8">{{ $items->links() }}</div>

            {{-- Lightbox --}}
            <div x-show="open" x-cloak x-transition.opacity
                 @keydown.escape.window="open = false"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
                 @click="open = false">
                <div class="max-w-3xl w-full" @click.stop>
                    <img :src="img" class="w-full max-h-[70vh] object-contain rounded-xl">
                    <div class="mt-3 text-white">
                        <h3 class="font-serif text-lg font-semibold" x-text="title"></h3>
                        <p class="text-sm text-white/70 mt-1" x-text="desc"></p>
                    </div>
                    <button @click="open = false" class="absolute top-4 right-4 text-white/80 hover:text-white" aria-label="Tutup">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        @else
            <x-empty-state title="Galeri masih kosong" message="Dokumentasi kegiatan akan ditampilkan di sini." />
        @endif
    </div>
</x-public-layout>
