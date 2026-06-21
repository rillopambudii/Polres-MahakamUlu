<x-public-layout :title="$heading" :description="$subheading">
    {{-- Header --}}
    <section class="border-b border-gray-100 bg-gray-50/60">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 py-12">
            @if ($accent ?? null)
                <span class="inline-block h-1 w-12 rounded mb-4" style="background-color: {{ $accent }}"></span>
            @endif
            <h1 class="font-serif text-3xl md:text-4xl font-bold tracking-tight">{{ $heading }}</h1>
            <p class="mt-2 text-gray-500">{{ $subheading }}</p>

            @isset($query)
                <form action="{{ route('berita.search') }}" method="GET" class="mt-6 max-w-md">
                    <input type="search" name="q" value="{{ $query }}" placeholder="Cari berita…"
                           class="w-full rounded-full border-gray-300 focus:ring-brand-500 focus:border-brand-500">
                </form>
            @endisset
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 py-12">
        <div class="grid lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                @if ($articles->isNotEmpty())
                    <div class="space-y-8">
                        @foreach ($articles as $article)
                            <x-article-card :article="$article" horizontal class="sm:!flex-row" />
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $articles->links() }}</div>
                @else
                    <x-empty-state
                        title="Tidak ada berita ditemukan"
                        message="Coba kata kunci lain atau jelajahi kategori yang tersedia." />
                @endif
            </div>

            <aside class="lg:col-span-1">
                <div class="sticky top-20">
                    <h2 class="font-serif text-xl font-semibold mb-5">Populer</h2>
                    <ol class="space-y-5">
                        @foreach ($popular as $i => $p)
                            <li class="flex gap-3">
                                <span class="font-serif text-xl font-bold text-gray-200 w-6 shrink-0">{{ $i + 1 }}</span>
                                <h3 class="font-medium leading-snug text-sm">
                                    <a href="{{ $p->publicUrl() }}" class="hover:text-brand-600 transition">{{ $p->title }}</a>
                                </h3>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    </div>
</x-public-layout>
