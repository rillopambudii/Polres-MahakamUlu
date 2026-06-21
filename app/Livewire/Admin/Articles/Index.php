<?php

namespace App\Livewire\Admin\Articles;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use App\Services\ArticleService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Artikel')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $author = '';

    // State untuk modal reject
    public ?int $rejectingId = null;
    public string $rejectNote = '';

    public function updating($name): void
    {
        if (in_array($name, ['search', 'status', 'author'], true)) {
            $this->resetPage();
        }
    }

    public function submitReview(int $id, ArticleService $service): void
    {
        $article = Article::findOrFail($id);
        $this->authorize('submitReview', $article);
        $service->submitForReview($article);
        session()->flash('status', 'Artikel dikirim untuk direview.');
    }

    public function approve(int $id, ArticleService $service): void
    {
        $article = Article::findOrFail($id);
        $this->authorize('review', $article);
        $service->approve($article, auth()->user(), publishNow: true);
        session()->flash('status', 'Artikel disetujui dan diterbitkan.');
    }

    public function startReject(int $id): void
    {
        $this->rejectingId = $id;
        $this->rejectNote = '';
    }

    public function reject(ArticleService $service): void
    {
        $this->validate(
            ['rejectNote' => ['required', 'string', 'min:5', 'max:1000']],
            ['rejectNote.required' => 'Catatan revisi wajib diisi.', 'rejectNote.min' => 'Catatan minimal 5 karakter.']
        );

        $article = Article::findOrFail($this->rejectingId);
        $this->authorize('review', $article);
        $service->reject($article, auth()->user(), $this->rejectNote);

        $this->reset('rejectingId', 'rejectNote');
        session()->flash('status', 'Artikel dikembalikan ke penulis dengan catatan revisi.');
    }

    public function publish(int $id, ArticleService $service): void
    {
        $article = Article::findOrFail($id);
        $this->authorize('publish', $article);
        $service->publish($article, auth()->user());
        session()->flash('status', 'Artikel diterbitkan.');
    }

    public function archive(int $id, ArticleService $service): void
    {
        $article = Article::findOrFail($id);
        $this->authorize('publish', $article);
        $service->archive($article);
        session()->flash('status', 'Artikel diarsipkan.');
    }

    public function delete(int $id): void
    {
        $article = Article::findOrFail($id);
        $this->authorize('delete', $article);
        $article->delete();
        session()->flash('status', 'Artikel dihapus.');
    }

    public function render(): View
    {
        $user = auth()->user();

        $query = Article::with('category', 'author')
            ->when($user->isAuthorOnly(), fn ($q) => $q->where('author_id', $user->id))
            ->when($this->search !== '', fn ($q) => $q->where('title', 'like', '%'.$this->search.'%'))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->when($this->author !== '', fn ($q) => $q->where('author_id', $this->author))
            ->latest();

        $authors = $user->isAuthorOnly()
            ? collect()
            : User::role('author')->orderBy('name')->get(['id', 'name']);

        return view('livewire.admin.articles.index', [
            'articles' => $query->paginate(12),
            'statuses' => ArticleStatus::options(),
            'authors' => $authors,
        ]);
    }
}
