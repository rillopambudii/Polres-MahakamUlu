{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ config('app.name') }}</title>
        <link>{{ url('/berita') }}</link>
        <description>Berita terkini dari {{ config('app.name') }}</description>
        <language>id</language>
        <atom:link href="{{ route('berita.rss') }}" rel="self" type="application/rss+xml" />
        @foreach ($articles as $article)
            <item>
                <title>{{ $article->title }}</title>
                <link>{{ $article->publicUrl() }}</link>
                <guid isPermaLink="true">{{ $article->publicUrl() }}</guid>
                <description>{{ $article->excerpt }}</description>
                @if ($article->category)
                    <category>{{ $article->category->name }}</category>
                @endif
                <pubDate>{{ $article->published_at?->toRfc2822String() }}</pubDate>
            </item>
        @endforeach
    </channel>
</rss>
