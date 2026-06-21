<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use App\Observers\ArticleObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[ObservedBy(ArticleObserver::class)]
class Article extends Model
{
    use HasFactory, HasSlug, SoftDeletes, LogsActivity, Searchable;

    /**
     * Mass-assignment whitelist (PRD §7). `status` is fillable but transitions are
     * gated by ArticlePolicy + Form Requests — an author can never set `published`.
     */
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'featured_image',
        'category_id', 'author_id', 'editor_id',
        'status', 'review_note', 'published_at',
        'reading_time', 'meta_title', 'meta_description',
    ];

    protected $casts = [
        'status' => ArticleStatus::class,
        'published_at' => 'datetime',
        'view_count' => 'integer',
        'reading_time' => 'integer',
    ];

    // ── Slug ────────────────────────────────────────────────────────────────
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate(); // slug stabil setelah dibuat (SEO)
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Audit log (PRD §6.8) ─────────────────────────────────────────────────
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'status', 'category_id', 'published_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('article');
    }

    // ── Scout search (PRD §6.6) ──────────────────────────────────────────────
    /** @return array<string,mixed> */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'content' => strip_tags($this->content),
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->status === ArticleStatus::Published;
    }

    // ── Relationships ────────────────────────────────────────────────────────
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ArticleRevision::class)->latest();
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ArticlePhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('status', 'approved')->latest();
    }

    // ── Scopes ───────────────────────────────────────────────────────────────
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', ArticleStatus::Published)
            ->where('published_at', '<=', now());
    }

    public function scopeDueForPublishing(Builder $query): Builder
    {
        return $query
            ->where('status', ArticleStatus::Scheduled)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /** Popular = view count dalam 7 hari terakhir (PRD §6.6). */
    public function scopePopular(Builder $query): Builder
    {
        return $query->published()
            ->where('published_at', '>=', now()->subDays(7))
            ->orderByDesc('view_count');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────
    public function isPublished(): bool
    {
        return $this->status === ArticleStatus::Published
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function publicUrl(): string
    {
        // Path dibangun langsung agar model tak bergantung pendaftaran route.
        // Cocok dengan route publik /berita/{category}/{slug} (Fase 4).
        return url('/berita/'.($this->category?->slug ?? 'umum').'/'.$this->slug);
    }

    /** URL gambar utama; dukung path storage internal maupun URL eksternal (mis. foto dummy). */
    public function imageUrl(): ?string
    {
        if (! $this->featured_image) {
            return null;
        }

        return Str::startsWith($this->featured_image, ['http://', 'https://'])
            ? $this->featured_image
            : \Illuminate\Support\Facades\Storage::url($this->featured_image);
        // Catatan: URL eksternal dilewatkan apa adanya, path lokal via Storage.
    }

    /** Hitung reading time dari konten (word count / 200 wpm). */
    public static function estimateReadingTime(?string $html): int
    {
        $words = str_word_count(strip_tags((string) $html));

        return max(1, (int) ceil($words / 200));
    }
}
