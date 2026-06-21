<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(): View
    {
        // Cache hanya ID (bukan model utuh) supaya aman dari masalah serialisasi.
        // Invalidasi otomatis saat artikel berubah (lihat ArticleObserver). PRD §13.
        $ids = cache()->remember('berita.home.ids', now()->addMinutes(10), function () {
            $featured = Article::published()->latest('published_at')->value('id');

            $latest = Article::published()
                ->when($featured, fn ($q) => $q->whereKeyNot($featured))
                ->latest('published_at')->take(6)->pluck('id')->all();

            $popular = Article::popular()->take(5)->pluck('id')->all();

            return compact('featured', 'latest', 'popular');
        });

        $featured = $ids['featured']
            ? Article::with('category', 'author')->find($ids['featured'])
            : null;

        $latest = $this->loadOrdered($ids['latest'], ['category', 'author']);
        $popular = $this->loadOrdered($ids['popular'], ['category']);

        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();

        return view('berita.index', compact('featured', 'latest', 'popular', 'categories'));
    }

    /**
     * Ambil artikel berdasarkan daftar ID sambil menjaga urutannya.
     *
     * @param  array<int,int>  $ids
     * @param  array<int,string>  $with
     */
    private function loadOrdered(array $ids, array $with): \Illuminate\Support\Collection
    {
        if ($ids === []) {
            return collect();
        }

        return Article::with($with)->whereIn('id', $ids)->get()
            ->sortBy(fn ($a) => array_search($a->id, $ids, true))
            ->values();
    }

    public function category(Category $category): View
    {
        $articles = Article::published()
            ->where('category_id', $category->id)
            ->with('category', 'author')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('berita.list', [
            'heading' => $category->name,
            'subheading' => $category->description ?? 'Kumpulan berita kategori '.$category->name,
            'accent' => $category->color,
            'articles' => $articles,
            'popular' => Article::popular()->with('category')->take(5)->get(),
        ]);
    }

    public function tag(Tag $tag): View
    {
        $articles = Article::published()
            ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
            ->with('category', 'author')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('berita.list', [
            'heading' => '#'.$tag->name,
            'subheading' => 'Berita dengan tag '.$tag->name,
            'accent' => null,
            'articles' => $articles,
            'popular' => Article::popular()->with('category')->take(5)->get(),
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $articles = $q === ''
            ? Article::published()->whereRaw('1 = 0')->paginate(10)
            : Article::search($q)->query(fn ($builder) => $builder->published()->with('category', 'author'))
                ->paginate(10)->withQueryString();

        return view('berita.list', [
            'heading' => 'Hasil pencarian',
            'subheading' => $q === '' ? 'Masukkan kata kunci' : 'Menampilkan hasil untuk "'.$q.'"',
            'accent' => null,
            'articles' => $articles,
            'popular' => Article::popular()->with('category')->take(5)->get(),
            'query' => $q,
        ]);
    }

    public function show(Category $category, string $slug): View
    {
        $article = Article::published()
            ->where('category_id', $category->id)
            ->where('slug', $slug)
            ->with('category', 'author', 'editor', 'tags', 'photos')
            ->firstOrFail();

        // Hitung view tanpa memicu event/timestamp (PRD §6.6 popular by view).
        $article->incrementQuietly('view_count');

        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->take(3)->get();

        $comments = $article->approvedComments()->whereNull('parent_id')->get();

        return view('berita.show', compact('article', 'related', 'comments'));
    }

    public function rss(): Response
    {
        $articles = Article::published()->with('category')->latest('published_at')->take(30)->get();

        return response()
            ->view('berita.rss', compact('articles'))
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
