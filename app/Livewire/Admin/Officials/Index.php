<?php

namespace App\Livewire\Admin\Officials;

use App\Models\Official;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Pejabat Utama')]
class Index extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;
    public string $name = '';
    public string $position = '';
    public int $sort_order = 0;
    public $photo;                 // upload baru
    public ?string $existingPhoto = null;

    public function mount(): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:120'],
            'sort_order' => ['integer', 'min:0'],
            'photo' => [$this->editingId ? 'nullable' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected array $messages = [
        'name.required' => 'Nama wajib diisi.',
        'position.required' => 'Jabatan wajib diisi.',
        'photo.image' => 'Berkas harus berupa gambar.',
        'photo.max' => 'Ukuran foto maksimal 2 MB.',
    ];

    public function edit(int $id): void
    {
        $o = Official::findOrFail($id);
        $this->editingId = $o->id;
        $this->name = $o->name;
        $this->position = $o->position;
        $this->sort_order = $o->sort_order;
        $this->existingPhoto = $o->photo;
        $this->photo = null;
        $this->resetValidation();
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'name', 'position', 'sort_order', 'photo', 'existingPhoto');
        $this->resetValidation();
    }

    public function save(ImageUploadService $images): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);
        $data = $this->validate();

        $payload = [
            'name' => $data['name'],
            'position' => $data['position'],
            'sort_order' => $data['sort_order'],
        ];

        if ($this->photo) {
            // Foto potret 4:5
            $payload['photo'] = $images->store($this->photo, 'officials', 480, 600);
            $images->delete($this->existingPhoto);
        }

        Official::updateOrCreate(['id' => $this->editingId], $payload);
        session()->flash('status', $this->editingId ? 'Pejabat diperbarui.' : 'Pejabat ditambahkan.');
        $this->resetForm();
    }

    public function delete(int $id, ImageUploadService $images): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);
        $o = Official::findOrFail($id);
        $images->delete($o->photo);
        $o->delete();
        session()->flash('status', 'Pejabat dihapus.');
    }

    public function render(): View
    {
        return view('livewire.admin.officials.index', [
            'officials' => Official::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
