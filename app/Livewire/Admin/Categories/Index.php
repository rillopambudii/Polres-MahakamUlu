<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Kategori')]
class Index extends Component
{
    public ?int $editingId = null;
    public string $name = '';
    public string $color = '#2b59ff';
    public ?int $parent_id = null;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100',
                Rule::unique('categories', 'name')->ignore($this->editingId)],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'parent_id' => ['nullable', Rule::exists('categories', 'id')],
        ];
    }

    protected array $messages = [
        'name.required' => 'Nama kategori wajib diisi.',
        'name.unique' => 'Kategori dengan nama itu sudah ada.',
        'color.regex' => 'Warna harus berupa kode hex, mis. #2b59ff.',
    ];

    public function mount(): void
    {
        $this->authorize('manage', Category::class);
    }

    public function edit(int $id): void
    {
        $c = Category::findOrFail($id);
        $this->editingId = $c->id;
        $this->name = $c->name;
        $this->color = $c->color;
        $this->parent_id = $c->parent_id;
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'name', 'parent_id');
        $this->color = '#2b59ff';
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->authorize('manage', Category::class);
        $data = $this->validate();

        Category::updateOrCreate(['id' => $this->editingId], $data);
        session()->flash('status', $this->editingId ? 'Kategori diperbarui.' : 'Kategori ditambahkan.');
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->authorize('delete', $category);
        $category->delete();
        session()->flash('status', 'Kategori dihapus.');
    }

    public function render(): View
    {
        return view('livewire.admin.categories.index', [
            'categories' => Category::withCount('articles')->with('parent')->orderBy('name')->get(),
            'parents' => Category::whereNull('parent_id')->orderBy('name')->get(),
        ]);
    }
}
