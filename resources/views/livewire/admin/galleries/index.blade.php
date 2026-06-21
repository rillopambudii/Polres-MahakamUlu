<div>
    <h1 class="font-serif text-2xl font-semibold mb-1">Galeri</h1>
    <p class="text-sm text-gray-500 mb-6">Tambahkan foto kegiatan beserta judul dan deskripsi.</p>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Form --}}
        <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 h-fit">
            <h3 class="font-medium mb-4">{{ $editingId ? 'Edit Foto' : 'Tambah Foto Kegiatan' }}</h3>
            <form wire:submit="save" class="space-y-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Judul kegiatan</label>
                    <input type="text" wire:model="title" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Deskripsi</label>
                    <textarea wire:model="description" rows="3" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500" placeholder="Ceritakan kegiatannya…"></textarea>
                    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal kegiatan</label>
                    <input type="date" wire:model="taken_at" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    @error('taken_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Foto <span class="text-gray-400 font-normal">(16:9)</span></label>
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" class="mb-2 aspect-video w-full rounded-lg object-cover">
                    @elseif ($existingPhoto)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($existingPhoto) }}" class="mb-2 aspect-video w-full rounded-lg object-cover">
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
            @if ($items->isNotEmpty())
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($items as $g)
                        <div wire:key="gal-{{ $g->id }}" class="rounded-xl bg-white ring-1 ring-gray-200 overflow-hidden">
                            <div class="aspect-video bg-gray-100">
                                <img src="{{ $g->photoUrl() }}" class="h-full w-full object-cover">
                            </div>
                            <div class="p-3">
                                <div class="font-semibold text-sm">{{ $g->title }}</div>
                                @if ($g->taken_at)
                                    <div class="text-xs text-gray-400">{{ $g->taken_at->translatedFormat('d M Y') }}</div>
                                @endif
                                @if ($g->description)
                                    <p class="mt-1 text-xs text-gray-500 line-clamp-2">{{ $g->description }}</p>
                                @endif
                                <div class="mt-2 flex gap-3 text-xs">
                                    <button wire:click="edit({{ $g->id }})" class="font-medium text-brand-600 hover:text-brand-700">Edit</button>
                                    <button wire:click="delete({{ $g->id }})" wire:confirm="Hapus foto ini?" class="font-medium text-red-600 hover:text-red-700">Hapus</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $items->links() }}</div>
            @else
                <x-empty-state title="Galeri masih kosong" message="Unggah foto kegiatan lewat form di samping." />
            @endif
        </div>
    </div>
</div>
