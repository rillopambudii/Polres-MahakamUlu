<?php

namespace App\Livewire\Admin\Profil;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Visi & Misi')]
class VisiMisi extends Component
{
    public string $visi = '';
    /** @var array<int,string> */
    public array $misi = [];

    public function mount(): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);

        $this->visi = (string) Setting::get('profil.visi', '');
        $this->misi = json_decode((string) Setting::get('profil.misi', '[]'), true) ?: [''];
        if ($this->misi === []) {
            $this->misi = [''];
        }
    }

    public function addMisi(): void
    {
        $this->misi[] = '';
    }

    public function removeMisi(int $i): void
    {
        unset($this->misi[$i]);
        $this->misi = array_values($this->misi);
        if ($this->misi === []) {
            $this->misi = [''];
        }
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('content.manage'), 403);

        $this->validate([
            'visi' => ['required', 'string', 'max:2000'],
            'misi' => ['array'],
            'misi.*' => ['nullable', 'string', 'max:500'],
        ], [
            'visi.required' => 'Visi wajib diisi.',
        ]);

        $misi = array_values(array_filter(array_map('trim', $this->misi)));

        Setting::set('profil.visi', trim($this->visi));
        Setting::set('profil.misi', json_encode($misi, JSON_UNESCAPED_UNICODE));

        session()->flash('status', 'Visi & Misi berhasil disimpan.');
    }

    public function render(): View
    {
        return view('livewire.admin.profil.visi-misi');
    }
}
