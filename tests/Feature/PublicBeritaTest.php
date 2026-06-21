<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicBeritaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function publishedArticle(array $attrs = []): Article
    {
        $author = User::factory()->create();

        return Article::factory()->for(Category::factory())->create(array_merge([
            'author_id' => $author->id,
            'status' => ArticleStatus::Published,
            'published_at' => now()->subDay(),
        ], $attrs));
    }

    public function test_homepage_lists_published_articles(): void
    {
        $article = $this->publishedArticle(['title' => 'Judul Berita Tayang']);

        $this->get('/berita')->assertOk()->assertSee('Judul Berita Tayang');
    }

    public function test_draft_articles_are_not_visible_publicly(): void
    {
        $draft = $this->publishedArticle(['title' => 'Rahasia Draft', 'status' => ArticleStatus::Draft, 'published_at' => null]);

        $this->get('/berita')->assertOk()->assertDontSee('Rahasia Draft');
    }

    public function test_article_detail_renders_and_increments_views(): void
    {
        $article = $this->publishedArticle(['view_count' => 5]);

        $this->get($article->publicUrl())
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee('menit baca');

        $this->assertSame(6, $article->fresh()->view_count);
    }

    public function test_category_listing_works(): void
    {
        $article = $this->publishedArticle();
        $this->get(route('berita.category', $article->category))
            ->assertOk()
            ->assertSee($article->title);
    }

    public function test_unpublished_article_detail_returns_404(): void
    {
        $draft = $this->publishedArticle(['status' => ArticleStatus::Draft, 'published_at' => null]);
        $this->get(url('/berita/'.$draft->category->slug.'/'.$draft->slug))->assertNotFound();
    }

    public function test_rss_feed_returns_xml(): void
    {
        $this->publishedArticle(['title' => 'Berita RSS']);
        $res = $this->get('/berita/rss');
        $res->assertOk();
        $this->assertStringContainsString('application/rss+xml', $res->headers->get('Content-Type'));
        $res->assertSee('Berita RSS', false);
    }

    public function test_root_redirects_to_berita(): void
    {
        $this->get('/')->assertRedirect('/berita');
    }
}
