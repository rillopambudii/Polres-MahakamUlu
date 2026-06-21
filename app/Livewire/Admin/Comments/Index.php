<?php

namespace App\Livewire\Admin\Comments;

use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Moderasi Komentar')]
class Index extends Component
{
    use WithPagination;

    #[Url]
    public string $status = 'pending';

    public function mount(): void
    {
        $this->authorize('moderate', Comment::class);
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function setStatus(int $id, string $status): void
    {
        $this->authorize('moderate', Comment::class);
        abort_unless(in_array($status, ['approved', 'pending', 'spam', 'rejected'], true), 422);

        Comment::whereKey($id)->update(['status' => $status]);
        session()->flash('status', 'Status komentar diperbarui.');
    }

    public function delete(int $id): void
    {
        $this->authorize('moderate', Comment::class);
        Comment::findOrFail($id)->delete();
        session()->flash('status', 'Komentar dihapus.');
    }

    public function render(): View
    {
        return view('livewire.admin.comments.index', [
            'comments' => Comment::with('article')
                ->when($this->status !== 'all', fn ($q) => $q->where('status', $this->status))
                ->latest()
                ->paginate(15),
            'counts' => [
                'pending' => Comment::where('status', 'pending')->count(),
                'spam' => Comment::where('status', 'spam')->count(),
                'approved' => Comment::where('status', 'approved')->count(),
            ],
        ]);
    }
}
