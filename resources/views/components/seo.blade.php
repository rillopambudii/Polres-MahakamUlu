@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
    'article' => null,
])

@php
    $siteName = config('app.name');
    $metaTitle = $title ?? $siteName;
    $metaDesc = \Illuminate\Support\Str::limit(strip_tags($description ?? ''), 160);
    $canonical = url()->current();

    if ($article) {
        $metaTitle = $article->meta_title ?: $article->title;
        $metaDesc = \Illuminate\Support\Str::limit(strip_tags($article->meta_description ?: $article->excerpt), 160);
        $image = $article->imageUrl() ?: $image;
        $type = 'article';
        $canonical = $article->publicUrl();
    }

    $imageUrl = $image ? (str_starts_with($image, 'http') ? $image : url($image)) : null;
@endphp

<title>{{ $metaTitle }} — {{ $siteName }}</title>
<meta name="description" content="{{ $metaDesc }}">
<link rel="canonical" href="{{ $canonical }}">

{{-- Open Graph --}}
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:url" content="{{ $canonical }}">
@if ($imageUrl)
    <meta property="og:image" content="{{ $imageUrl }}">
@endif

{{-- Twitter Card --}}
<meta name="twitter:card" content="{{ $imageUrl ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDesc }}">
@if ($imageUrl)
    <meta name="twitter:image" content="{{ $imageUrl }}">
@endif

@if ($article)
    {{-- JSON-LD NewsArticle (PRD §6.5) --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $article->title,
        'description' => $metaDesc,
        'image' => $imageUrl ? [$imageUrl] : [],
        'datePublished' => $article->published_at?->toIso8601String(),
        'dateModified' => $article->updated_at?->toIso8601String(),
        'author' => [
            '@type' => 'Person',
            'name' => $article->author?->name,
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => $siteName,
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $canonical,
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endif
