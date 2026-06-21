<?php

namespace App\Observers;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;

class ArticleObserver
{
    public function saved(Article $article): void
    {
        $this->flush();
    }

    public function deleted(Article $article): void
    {
        $this->flush();
    }

    /** Invalidasi cache listing publik (PRD §13). */
    protected function flush(): void
    {
        Cache::forget('berita.home.ids');
    }
}
