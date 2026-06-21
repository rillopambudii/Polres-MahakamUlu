<x-public-layout :article="$article">
    @php
        $img = $article->imageUrl();
        $shareUrl = urlencode($article->publicUrl());
        $shareText = urlencode($article->title);
    @endphp

    {{-- Reading progress bar (PRD §6.6, estetika) --}}
    <div x-data="{ p: 0 }"
         @scroll.window="
            const h = document.documentElement;
            p = Math.min(100, (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100 || 0);"
         class="fixed top-0 inset-x-0 z-50 h-1 bg-transparent">
        <div class="reading-progress h-full bg-brand-600 transition-[width] duration-150" :style="`width: ${p}%`"></div>
    </div>

    <article class="mx-auto max-w-3xl px-4 sm:px-6 py-10 lg:py-14">
        {{-- Header --}}
        <header>
            <x-category-badge :category="$article->category" />
            <h1 class="mt-4 font-serif text-3xl md:text-5xl font-bold leading-tight tracking-tight">{{ $article->title }}</h1>
            <p class="mt-4 text-lg text-gray-500">{{ $article->excerpt }}</p>

            {{-- Byline (PRD §6.3) --}}
            <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-gray-500 border-y border-gray-100 py-4">
                <span>Ditulis oleh <strong class="text-gray-800">{{ $article->author?->name }}</strong></span>
                @if ($article->editor)
                    <span class="text-gray-300">·</span>
                    <span>disunting oleh <strong class="text-gray-800">{{ $article->editor->name }}</strong></span>
                @endif
                <span class="text-gray-300">·</span>
                <span>{{ $article->published_at?->translatedFormat('d F Y') }}</span>
                <span class="text-gray-300">·</span>
                <span>{{ $article->reading_time }} menit baca</span>
            </div>
        </header>

        {{-- Featured image --}}
        @if ($img)
            <figure class="mt-8">
                <img src="{{ $img }}" alt="{{ $article->title }}" class="w-full rounded-2xl aspect-video object-cover">
            </figure>
        @endif

        {{-- Body --}}
        <div class="article-body mt-8">
            {!! $article->content !!}
        </div>

        {{-- Galeri foto artikel --}}
        @if ($article->photos->isNotEmpty())
            <div class="mt-10" x-data="{ open: false, img: '', cap: '' }">
                <h2 class="font-serif text-xl font-semibold mb-4">Galeri Foto</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach ($article->photos as $p)
                        <button type="button" class="group text-left"
                                @click="open = true; img = '{{ $p->url() }}'; cap = @js($p->caption)">
                            <div class="aspect-[4/3] rounded-lg overflow-hidden bg-gray-100 ring-1 ring-gray-200">
                                <img src="{{ $p->url() }}" alt="{{ $p->caption ?? $article->title }}" loading="lazy"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            @if ($p->caption)
                                <p class="mt-1 text-xs text-gray-500 line-clamp-1">{{ $p->caption }}</p>
                            @endif
                        </button>
                    @endforeach
                </div>

                <div x-show="open" x-cloak x-transition.opacity @keydown.escape.window="open = false"
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" @click="open = false">
                    <div class="max-w-3xl w-full" @click.stop>
                        <img :src="img" class="w-full max-h-[75vh] object-contain rounded-xl">
                        <p class="mt-3 text-sm text-white/80" x-text="cap"></p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Tags --}}
        @if ($article->tags->isNotEmpty())
            <div class="mt-8 flex flex-wrap gap-2">
                @foreach ($article->tags as $tag)
                    <a href="{{ route('berita.tag', $tag) }}"
                       class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-600 hover:bg-gray-200 transition">#{{ $tag->name }}</a>
                @endforeach
            </div>
        @endif

        {{-- Share (PRD §6.6) --}}
        <div class="mt-8 flex items-center gap-3 border-t border-gray-100 pt-6"
             x-data="{ copied: false }">
            <span class="text-sm font-medium text-gray-500">Bagikan:</span>
            <a target="_blank" rel="noopener" href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}"
               class="rounded-full bg-gray-100 px-4 py-2 text-sm hover:bg-green-100 hover:text-green-700 transition">WhatsApp</a>
            <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
               class="rounded-full bg-gray-100 px-4 py-2 text-sm hover:bg-blue-100 hover:text-blue-700 transition">Facebook</a>
            <a target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}"
               class="rounded-full bg-gray-100 px-4 py-2 text-sm hover:bg-gray-900 hover:text-white transition">X</a>
            <button type="button"
                    @click="navigator.clipboard.writeText('{{ $article->publicUrl() }}'); copied = true; setTimeout(() => copied = false, 1800)"
                    class="rounded-full bg-gray-100 px-4 py-2 text-sm hover:bg-gray-200 transition">
                <span x-show="!copied">Salin Link</span>
                <span x-show="copied" x-cloak class="text-green-600">Tersalin!</span>
            </button>
        </div>
        {{-- ============ Komentar ============ --}}
        <section class="mt-12 border-t border-gray-100 pt-8">
            <h2 class="font-serif text-2xl font-semibold mb-1">Komentar</h2>
            <p class="text-sm text-gray-400 mb-6">Komentar ditinjau moderator sebelum tampil.</p>

            @if (session('comment_status'))
                <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                    {{ session('comment_status') }}
                </div>
            @endif

            {{-- Daftar komentar (approved saja) --}}
            @if ($comments->isNotEmpty())
                <ul class="space-y-6 mb-10">
                    @foreach ($comments as $comment)
                        <li class="flex gap-3">
                            <div class="h-10 w-10 shrink-0 rounded-full bg-gray-100 grid place-items-center font-medium text-gray-500">
                                {{ Str::upper(Str::substr($comment->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-gray-900">{{ $comment->name }}</span>
                                    <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mt-1 text-gray-600 text-sm">{{ $comment->content }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-gray-400 mb-10">Belum ada komentar. Jadilah yang pertama.</p>
            @endif

            {{-- Form komentar (honeypot: field 'website' tersembunyi) --}}
            <form method="POST" action="{{ route('berita.comment.store', $article) }}" class="rounded-2xl bg-gray-50 p-6 space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email <span class="text-gray-400 font-normal">(tidak ditampilkan)</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Komentar</label>
                    <textarea name="content" rows="3" required
                              class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('content') }}</textarea>
                    @error('content') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                {{-- Honeypot --}}
                <div class="hidden" aria-hidden="true">
                    <label>Website</label>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-700">
                    Kirim Komentar
                </button>
            </form>
        </section>
    </article>

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <section class="border-t border-gray-100 bg-gray-50/60">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 py-14">
                <h2 class="font-serif text-2xl font-semibold mb-8">Berita Terkait</h2>
                <div class="grid sm:grid-cols-3 gap-x-6 gap-y-8">
                    @foreach ($related as $r)
                        <x-article-card :article="$r" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-public-layout>
