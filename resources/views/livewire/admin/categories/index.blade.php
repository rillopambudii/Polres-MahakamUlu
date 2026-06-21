<div>
    <h1 class="font-serif text-2xl font-semibold mb-6">Kategori</h1>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Form --}}
        <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 h-fit">
            <h3 class="font-medium mb-4">{{ $editingId ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
            <form wire:submit="save" class="space-y-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama</label>
                    <input type="text" wire:model="name" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Warna badge</label>
                    <div class="flex items-center gap-2">
                        <input type="color" wire:model="color" class="h-9 w-12 rounded border-gray-300">
                        <input type="text" wire:model="color" class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    @error('color') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Induk <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <select wire:model="parent_id" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                        <option value="">— Kategori utama —</option>
                        @foreach ($parents as $p)
                            @if ($p->id !== $editingId)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endif
                        @endforeach
                    </select>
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
        <div class="lg:col-span-2 rounded-xl bg-white ring-1 ring-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Induk</th><th class="px-4 py-3">Artikel</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($categories as $c)
                        <tr wire:key="cat-{{ $c->id }}" class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full" style="background-color: {{ $c->color }}"></span>
                                    <span class="font-medium">{{ $c->name }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $c->parent?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $c->articles_count }}</td>
                            <td class="px-4 py-3 text-right text-xs">
                                <button wire:click="edit({{ $c->id }})" class="font-medium text-brand-600 hover:text-brand-700">Edit</button>
                                @if ($c->articles_count === 0)
                                    <button wire:click="delete({{ $c->id }})" wire:confirm="Hapus kategori ini?" class="ml-2 font-medium text-red-600 hover:text-red-700">Hapus</button>
                                @else
                                    <span class="ml-2 text-gray-300" title="Masih punya artikel">Hapus</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-12 text-center text-sm text-gray-400">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
