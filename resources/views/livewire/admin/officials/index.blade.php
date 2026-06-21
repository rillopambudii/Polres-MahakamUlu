<div>
    <h1 class="font-serif text-2xl font-semibold mb-1">Pejabat Utama</h1>
    <p class="text-sm text-gray-500 mb-6">Kelola daftar pejabat: nama, jabatan, dan foto.</p>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Form --}}
        <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 h-fit">
            <h3 class="font-medium mb-4">{{ $editingId ? 'Edit Pejabat' : 'Tambah Pejabat' }}</h3>
            <form wire:submit="save" class="space-y-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama</label>
                    <input type="text" wire:model="name" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jabatan</label>
                    <input type="text" wire:model="position" placeholder="mis. Kapolres" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    @error('position') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Urutan</label>
                    <input type="number" wire:model="sort_order" min="0" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Foto <span class="text-gray-400 font-normal">(potret 4:5)</span></label>
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" class="mb-2 h-32 w-[6.4rem] rounded-lg object-cover">
                    @elseif ($existingPhoto)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($existingPhoto) }}" class="mb-2 h-32 w-[6.4rem] rounded-lg object-cover">
                    @endif
                    <input type="file" wire:model="photo" accept="image/*" class="block w-full text-xs text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm hover:file:bg-gray-200">
                    <div wire:loading wire:target="photo" class="text-xs text-gray-400 mt-1">Mengunggah…</div>
                    @error('photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-2 pt-1">
                    <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan</button>
                    @if ($editingId)
                        <button type="button" wire:click="resetForm" class="rounded-lg px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">Batal</button>
                    @endif
                </div>
            </form>
        </div>

        {{-- List --}}
        <div class="lg:col-span-2">
            @if ($officials->isNotEmpty())
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach ($officials as $o)
                        <div wire:key="off-{{ $o->id }}" class="rounded-xl bg-white ring-1 ring-gray-200 overflow-hidden">
                            <div class="aspect-[4/5] bg-gray-100">
                                @if ($o->photoUrl())
                                    <img src="{{ $o->photoUrl() }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full grid place-items-center text-gray-300">
                                        <svg class="h-12 w-12" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="font-semibold text-sm">{{ $o->name }}</div>
                                <div class="text-xs text-gray-500">{{ $o->position }}</div>
                                <div class="mt-2 flex gap-3 text-xs">
                                    <button wire:click="edit({{ $o->id }})" class="font-medium text-brand-600 hover:text-brand-700">Edit</button>
                                    <button wire:click="delete({{ $o->id }})" wire:confirm="Hapus pejabat ini?" class="font-medium text-red-600 hover:text-red-700">Hapus</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Belum ada data pejabat" message="Tambahkan pejabat lewat form di samping." />
            @endif
        </div>
    </div>
</div>
