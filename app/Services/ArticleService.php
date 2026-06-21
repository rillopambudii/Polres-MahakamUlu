<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use App\Notifications\ArticlePublishedNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Pusat logika editorial workflow. Semua transisi status melewati sini supaya
 * konsisten: revisi, sanitasi, notifikasi, dan transaksi DB (PRD §5, §8).
 */
class ArticleService
{
    /**
     * @param  array<string,mixed>  $data
     */
    public function store(array $data, User $author): Article
    {
        return DB::transaction(function () use ($data, $author) {
            $article = new Article;
            $article->fill($this->normalize($data));
            $article->author_id = $author->id;
            $article->reading_time = Article::estimateReadingTime($data['content'] ?? '');
            $article->excerpt = $this->excerpt($data);

            // Author tidak pernah bisa langsung publish (lapis kedua setelah Form Request).
            if (! $author->can('articles.publish')) {
                $article->status = ArticleStatus::Draft;
                $article->published_at = null;
            }

            $article->save();
            $this->syncTags($article, $data['tags'] ?? []);
            $this->snapshot($article, $author);

            return $article;
        });
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function update(Article $article, array $data, User $editor): Article
    {
        return DB::transaction(function () use ($article, $data, $editor) {
            // Snapshot versi LAMA sebelum ditimpa (PRD §6.8).
            $this->snapshot($article, $editor);

            $article->fill($this->normalize($data));
            $article->reading_time = Article::estimateReadingTime($data['content'] ?? $article->content);
            $article->excerpt = $this->excerpt($data, $article);

            if (! $editor->can('articles.publish')) {
                // Author edit ulang -> kembali ke draft, tak bisa naikkan status.
                $article->status = ArticleStatus::Draft;
                $article->published_at = null;
            }

            $article->save();
            $this->syncTags($article, $data['tags'] ?? null);

            return $article;
        });
    }

    public function submitForReview(Article $article): Article
    {
        $article->update([
            'status' => ArticleStatus::PendingReview,
            'review_note' => null,
        ]);

        return $article;
    }

    /**
     * Editor approve: publish sekarang atau jadwalkan.
     */
    public function approve(Article $article, User $editor, bool $publishNow = true, ?Carbon $scheduledAt = null): Article
    {
        return DB::transaction(function () use ($article, $editor, $publishNow, $scheduledAt) {
            $article->editor_id = $editor->id;

            if (! $publishNow && $scheduledAt) {
                $article->status = ArticleStatus::Scheduled;
                $article->published_at = $scheduledAt;
                $article->save();

                return $article;
            }

            return $this->publish($article, $editor);
        });
    }

    public function reject(Article $article, User $editor, string $note): Article
    {
        $article->update([
            'status' => ArticleStatus::Rejected,
            'editor_id' => $editor->id,
            'review_note' => $note,
        ]);

        return $article;
    }

    /**
     * Terbitkan artikel + notifikasi penulis. Dipakai juga oleh command scheduler.
     */
    public function publish(Article $article, ?User $editor = null): Article
    {
        return DB::transaction(function () use ($article, $editor) {
            $article->status = ArticleStatus::Published;
            $article->published_at = $article->published_at && $article->published_at->isFuture()
                ? $article->published_at
                : now();

            if ($editor) {
                $article->editor_id = $editor->id;
            }

            $article->save();

            // Notifikasi ke penulis bahwa artikel benar-benar tayang (PRD §6.4).
            $article->author?->notify(new ArticlePublishedNotification($article));

            return $article;
        });
    }

    public function archive(Article $article): Article
    {
        $article->update(['status' => ArticleStatus::Archived]);

        return $article;
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * @param  array<string,mixed>  $data
     * @return array<string,mixed>
     */
    protected function normalize(array $data): array
    {
        if (empty($data['slug']) && ! empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        return collect($data)->only([
            'title', 'slug', 'excerpt', 'content', 'featured_image',
            'category_id', 'status', 'published_at',
            'meta_title', 'meta_description',
        ])->toArray();
    }

    /**
     * @param  array<string,mixed>  $data
     */
    protected function excerpt(array $data, ?Article $article = null): string
    {
        if (! empty($data['excerpt'])) {
            return Str::limit($data['excerpt'], 160, '');
        }

        $source = $data['content'] ?? $article?->content ?? '';

        return Str::limit(trim(strip_tags($source)), 160, '…');
    }

    /**
     * @param  array<int>|null  $tagIds
     */
    protected function syncTags(Article $article, ?array $tagIds): void
    {
        if ($tagIds === null) {
            return; // null = jangan ubah relasi
        }

        $article->tags()->sync($tagIds);
    }

    protected function snapshot(Article $article, User $user): void
    {
        if (! $article->exists) {
            return;
        }

        $article->revisions()->create([
            'title' => $article->title,
            'content_snapshot' => $article->content,
            'edited_by' => $user->id,
        ]);
    }
}
