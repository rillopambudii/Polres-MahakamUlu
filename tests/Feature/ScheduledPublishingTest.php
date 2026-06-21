<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ScheduledPublishingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_due_scheduled_article_is_published_by_command(): void
    {
        Notification::fake();
        $author = tap(User::factory()->create(), fn ($u) => $u->assignRole('author'));

        $due = Article::factory()->for(Category::factory())->create([
            'author_id' => $author->id,
            'status' => ArticleStatus::Scheduled,
            'published_at' => now()->subMinute(),
        ]);

        $future = Article::factory()->for(Category::factory())->create([
            'author_id' => $author->id,
            'status' => ArticleStatus::Scheduled,
            'published_at' => now()->addDay(),
        ]);

        $this->artisan('articles:publish-scheduled')->assertSuccessful();

        $this->assertSame(ArticleStatus::Published, $due->fresh()->status);
        $this->assertSame(ArticleStatus::Scheduled, $future->fresh()->status);
        Notification::assertSentTo($author, \App\Notifications\ArticlePublishedNotification::class);
    }
}
