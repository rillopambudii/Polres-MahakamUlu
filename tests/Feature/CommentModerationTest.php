<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        RateLimiter::clear('comment:127.0.0.1');
    }

    private function article(): Article
    {
        return Article::factory()->for(Category::factory())->create([
            'author_id' => User::factory()->create()->id,
            'status' => ArticleStatus::Published,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_clean_comment_is_saved_as_pending(): void
    {
        $article = $this->article();

        $this->post(route('berita.comment.store', $article), [
            'name' => 'Warga',
            'email' => 'warga@example.com',
            'content' => 'Berita yang bagus dan bermanfaat, terima kasih.',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'status' => 'pending',
        ]);
    }

    public function test_profane_comment_is_auto_flagged_as_spam(): void
    {
        $article = $this->article();

        $this->post(route('berita.comment.store', $article), [
            'name' => 'Anon',
            'email' => 'anon@example.com',
            'content' => 'dasar anjing tidak berguna',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'status' => 'spam',
        ]);
    }

    public function test_honeypot_blocks_bot_submission(): void
    {
        $article = $this->article();

        $this->post(route('berita.comment.store', $article), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'content' => 'Beli produk murah di sini',
            'website' => 'http://spam.example.com', // honeypot terisi
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_only_approved_comments_appear_publicly(): void
    {
        $article = $this->article();
        $article->comments()->createMany([
            ['name' => 'A', 'email' => 'a@x.com', 'content' => 'Komentar disetujui', 'status' => 'approved'],
            ['name' => 'B', 'email' => 'b@x.com', 'content' => 'Komentar menunggu', 'status' => 'pending'],
            ['name' => 'C', 'email' => 'c@x.com', 'content' => 'Komentar spam', 'status' => 'spam'],
        ]);

        $res = $this->get($article->publicUrl());
        $res->assertSee('Komentar disetujui');
        $res->assertDontSee('Komentar menunggu');
        $res->assertDontSee('Komentar spam');
    }

    public function test_editor_can_approve_comment_from_admin(): void
    {
        $editor = tap(User::factory()->create(), fn ($u) => $u->assignRole('editor'));
        $article = $this->article();
        $comment = $article->comments()->create([
            'name' => 'X', 'email' => 'x@x.com', 'content' => 'tes', 'status' => 'pending',
        ]);

        \Livewire\Livewire::actingAs($editor)
            ->test(\App\Livewire\Admin\Comments\Index::class)
            ->call('setStatus', $comment->id, 'approved');

        $this->assertSame('approved', $comment->fresh()->status);
    }
}
