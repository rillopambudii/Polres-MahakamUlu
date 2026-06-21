<?php

namespace App\Livewire\Admin\Galleries;

use App\Models\Gallery;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Galeri')]
class Index extends Component
{
    use WithFileUploads, WithPagination;

    public ?int $editingId = null;
    public string $title = '';
    public ?string $description = null;
    public ?string $taken_at = null;
    public $photo;
    public ?string $existingPhoto = null;

    public function mount(): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'taken_at' => ['nullable', 'date'],
            // Foto wajib saat tambah baru; opsional saat edit.
            'photo' => [$this->editingId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    protected array $messages = [
        'title.required' => 'Judul kegiatan wajib diisi.',
        'photo.required' => 'Foto wajib diunggah.',
        'photo.image' => 'Berkas harus berupa gambar.',
        'photo.max' => 'Ukuran foto maksimal 4 MB.',
    ];

    public function edit(int $id): void
    {
        $g = Gallery::findOrFail($id);
        $this->editingId = $g->id;
        $this->title = $g->title;
        $this->description = $g->description;
        $this->taken_at = $g->taken_at?->format('Y-m-d');
        $this->existingPhoto = $g->photo;
        $this->photo = null;
        $this->resetValidation();
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'title', 'description', 'taken_at', 'photo', 'existingPhoto');
        $this->resetValidation();
    }

    public function save(ImageUploadService $images): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);
        $data = $this->validate();

        $payload = [
            'title' => $data['title'],
            'description' => $data['description'],
            'taken_at' => $data['taken_at'] ?: null,
        ];

        if ($this->photo) {
            $payload['photo'] = $images->store($this->photo, 'galleries', 1200, 675);
            $images->delete($this->existingPhoto);
        }

        Gallery::updateOrCreate(['id' => $this->editingId], $payload);
        session()->flash('status', $this->editingId ? 'Galeri diperbarui.' : 'Foto galeri ditambahkan.');
        $this->resetForm();
    }

    public function delete(int $id, ImageUploadService $images): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);
        $g = Gallery::findOrFail($id);
        $images->delete($g->photo);
        $g->delete();
        session()->flash('status', 'Foto galeri dihapus.');
    }

    public function render(): View
    {
        return view('livewire.admin.galleries.index', [
            'items' => Gallery::latest('taken_at')->latest('id')->paginate(12),
        ]);
    }
}
