<?php

namespace App\Livewire\Admin\Tags;

use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Tag')]
class Index extends Component
{
    public string $name = '';

    public function mount(): void
    {
        abort_unless(auth()->user()->can('tags.manage'), 403);
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('tags.manage'), 403);

        $this->validate(
            ['name' => ['required', 'string', 'max:50', Rule::unique('tags', 'slug')->where('slug', Str::slug($this->name))]],
            ['name.required' => 'Nama tag wajib diisi.', 'name.unique' => 'Tag itu sudah ada.']
        );

        Tag::firstOrCreate(['slug' => Str::slug($this->name)], ['name' => $this->name]);
        session()->flash('status', 'Tag ditambahkan.');
        $this->reset('name');
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->can('tags.manage'), 403);
        Tag::findOrFail($id)->delete();
        session()->flash('status', 'Tag dihapus.');
    }

    public function render(): View
    {
        return view('livewire.admin.tags.index', [
            'tags' => Tag::withCount('articles')->orderBy('name')->get(),
        ]);
    }
}
