@props([
    'article',
    'horizontal' => false,
])

@php
    $img = $article->imageUrl();
@endphp

<article {{ $attributes->merge(['class' => 'group ' . ($horizontal ? 'flex gap-4 items-start' : '')]) }}>
    <a href="{{ $article->publicUrl() }}"
       class="block overflow-hidden rounded-xl bg-gray-100 {{ $horizontal ? 'w-32 shrink-0 aspect-video' : 'aspect-video' }}">
        @if ($img)
            <img src="{{ $img }}" alt="{{ $article->title }}" loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="h-full w-full grid place-items-center text-gray-300">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 4.5h16.5a.75.75 0 0 1 .75.75v13.5a.75.75 0 0 1-.75.75H3.75a.75.75 0 0 1-.75-.75V5.25a.75.75 0 0 1 .75-.75Z"/></svg>
            </div>
        @endif
    </a>

    <div class="{{ $horizontal ? 'flex-1 min-w-0' : 'mt-3' }}">
        <div class="flex items-center gap-2 mb-1.5">
            <x-category-badge :category="$article->category" />
        </div>
        <h3 class="font-serif {{ $horizontal ? 'text-base' : 'text-lg' }} font-semibold leading-snug">
            <a href="{{ $article->publicUrl() }}" class="hover:text-brand-600 transition">{{ $article->title }}</a>
        </h3>
        @unless ($horizontal)
            <p class="mt-1.5 text-sm text-gray-500 line-clamp-2">{{ $article->excerpt }}</p>
        @endunless
        <div class="mt-2 flex items-center gap-2 text-xs text-gray-400">
            <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
            <span>·</span>
            <span>{{ $article->reading_time }} mnt baca</span>
        </div>
    </div>
</article>
