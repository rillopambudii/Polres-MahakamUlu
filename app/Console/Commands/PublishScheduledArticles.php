<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Console\Command;

class PublishScheduledArticles extends Command
{
    protected $signature = 'articles:publish-scheduled';

    protected $description = 'Terbitkan artikel terjadwal yang waktu tayangnya sudah tiba (PRD §6.4)';

    public function handle(ArticleService $service): int
    {
        $due = Article::dueForPublishing()->get();

        if ($due->isEmpty()) {
            $this->info('Tidak ada artikel terjadwal yang perlu diterbitkan.');

            return self::SUCCESS;
        }

        foreach ($due as $article) {
            $service->publish($article);
            $this->line("Diterbitkan: #{$article->id} — {$article->title}");
        }

        $this->info($due->count().' artikel berhasil diterbitkan.');

        return self::SUCCESS;
    }
}
