<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Livewire\Admin\Articles\Edit;
use App\Livewire\Admin\Articles\Index;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Services\ArticleService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ArticleWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function author(): User
    {
        return tap(User::factory()->create(), fn ($u) => $u->assignRole('author'));
    }

    private function editor(): User
    {
        return tap(User::factory()->create(), fn ($u) => $u->assignRole('editor'));
    }

    public function test_author_can_create_draft_but_cannot_publish_directly(): void
    {
        $author = $this->author();
        $category = Category::factory()->create();

        Livewire::actingAs($author)
            ->test(Edit::class)
            ->set('title', 'Berita Uji Coba Author')
            ->set('content', '<p>Ini adalah isi artikel yang cukup panjang untuk validasi.</p>')
            ->set('category_id', $category->id)
            ->set('status', 'draft')
            ->call('save')
            ->assertHasNoErrors();

        $article = Article::first();
        $this->assertNotNull($article);
        $this->assertSame(ArticleStatus::Draft, $article->status);
        $this->assertSame($author->id, $article->author_id);
    }

    public function test_author_cannot_set_published_status_privilege_escalation_blocked(): void
    {
        $author = $this->author();
        $category = Category::factory()->create();

        // Mencoba menyetel status 'published' langsung harus ditolak validasi.
        Livewire::actingAs($author)
            ->test(Edit::class)
            ->set('title', 'Coba Naikkan Status')
            ->set('content', '<p>Konten artikel yang valid dan panjang cukup.</p>')
            ->set('category_id', $category->id)
            ->set('status', 'published')
            ->call('save')
            ->assertHasErrors('status');

        $this->assertDatabaseCount('articles', 0);
    }

    public function test_editor_approves_pending_article_and_it_gets_published(): void
    {
        $author = $this->author();
        $editor = $this->editor();
        $category = Category::factory()->create();

        $article = Article::factory()->for($category)->create([
            'author_id' => $author->id,
            'status' => ArticleStatus::PendingReview,
            'published_at' => null,
        ]);

        Livewire::actingAs($editor)
            ->test(Index::class)
            ->call('approve', $article->id);

        $article->refresh();
        $this->assertSame(ArticleStatus::Published, $article->status);
        $this->assertSame($editor->id, $article->editor_id);
        $this->assertNotNull($article->published_at);
    }

    public function test_author_cannot_approve_other_peoples_articles(): void
    {
        $author = $this->author();
        $category = Category::factory()->create();
        $article = Article::factory()->for($category)->create([
            'author_id' => $author->id,
            'status' => ArticleStatus::PendingReview,
        ]);

        Livewire::actingAs($author)
            ->test(Index::class)
            ->call('approve', $article->id)
            ->assertForbidden();

        $this->assertSame(ArticleStatus::PendingReview, $article->fresh()->status);
    }

    public function test_reject_returns_article_to_author_with_note(): void
    {
        $editor = $this->editor();
        $author = $this->author();
        $category = Category::factory()->create();
        $article = Article::factory()->for($category)->create([
            'author_id' => $author->id,
            'status' => ArticleStatus::PendingReview,
        ]);

        Livewire::actingAs($editor)
            ->test(Index::class)
            ->call('startReject', $article->id)
            ->set('rejectNote', 'Lengkapi data narasumber dulu ya.')
            ->call('reject')
            ->assertHasNoErrors();

        $article->refresh();
        $this->assertSame(ArticleStatus::Rejected, $article->status);
        $this->assertStringContainsString('narasumber', $article->review_note);
    }

    public function test_publishing_creates_a_revision_snapshot_on_update(): void
    {
        $editor = $this->editor();
        $category = Category::factory()->create();
        $article = Article::factory()->for($category)->create([
            'author_id' => $editor->id,
            'content' => '<p>Versi pertama konten.</p>',
        ]);

        app(ArticleService::class)->update($article, [
            'title' => $article->title,
            'content' => '<p>Versi kedua konten yang diperbarui.</p>',
            'category_id' => $category->id,
            'status' => 'published',
        ], $editor);

        $this->assertDatabaseHas('article_revisions', [
            'article_id' => $article->id,
            'content_snapshot' => '<p>Versi pertama konten.</p>',
        ]);
    }

    public function test_content_is_sanitized_against_xss_via_editor(): void
    {
        $editor = $this->editor();
        $category = Category::factory()->create();

        Livewire::actingAs($editor)
            ->test(Edit::class)
            ->set('title', 'Artikel dengan skrip jahat')
            ->set('content', '<p>Halo</p><script>alert("xss")</script><img src=x onerror="alert(1)">')
            ->set('category_id', $category->id)
            ->set('status', 'draft')
            ->call('save')
            ->assertHasNoErrors();

        $content = Article::first()->content;
        $this->assertStringNotContainsString('<script', $content);
        $this->assertStringNotContainsString('onerror', $content);
        $this->assertStringContainsString('Halo', $content);
    }
}
