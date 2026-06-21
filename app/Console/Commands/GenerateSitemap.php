<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'berita:sitemap';

    protected $description = 'Generate sitemap.xml untuk portal berita (PRD §6.5)';

    public function handle(): int
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/berita')->setChangeFrequency(Url::CHANGE_FREQUENCY_HOURLY)->setPriority(1.0));

        Category::all()->each(function (Category $c) use ($sitemap) {
            $sitemap->add(
                Url::create('/berita/kategori/'.$c->slug)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                    ->setPriority(0.7)
            );
        });

        Article::published()->with('category')->get()->each(function (Article $a) use ($sitemap) {
            $sitemap->add(
                Url::create('/berita/'.($a->category?->slug ?? 'umum').'/'.$a->slug)
                    ->setLastModificationDate($a->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.8)
            );
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap dibuat di public/sitemap.xml');

        return self::SUCCESS;
    }
}
