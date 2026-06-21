<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ArticlePhoto extends Model
{
    protected $fillable = ['article_id', 'path', 'caption', 'sort_order'];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function url(): string
    {
        return \Illuminate\Support\Str::startsWith($this->path, ['http://', 'https://'])
            ? $this->path
            : Storage::url($this->path);
    }
}
