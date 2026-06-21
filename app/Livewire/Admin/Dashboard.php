<?php

namespace App\Livewire\Admin;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $base = Article::query();

        // Author hanya melihat statistik artikelnya sendiri.
        if ($user->isAuthorOnly()) {
            $base->where('author_id', $user->id);
        }

        $stats = [
            'total' => (clone $base)->count(),
            'published' => (clone $base)->where('status', ArticleStatus::Published)->count(),
            'pending' => (clone $base)->where('status', ArticleStatus::PendingReview)->count(),
            'scheduled' => (clone $base)->where('status', ArticleStatus::Scheduled)->count(),
        ];

        $recent = (clone $base)->with('category', 'author')->latest()->take(8)->get();

        $pendingReview = $user->can('articles.review')
            ? Article::with('author', 'category')
                ->where('status', ArticleStatus::PendingReview)
                ->latest()->take(5)->get()
            : collect();

        return view('livewire.admin.dashboard', compact('stats', 'recent', 'pendingReview'));
    }
}
