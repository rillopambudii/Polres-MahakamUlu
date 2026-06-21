<div>
    <h1 class="font-serif text-2xl font-semibold mb-6">Tag</h1>

    <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 mb-6 max-w-md">
        <form wire:submit="save" class="flex gap-2">
            <input type="text" wire:model="name" placeholder="Nama tag baru"
                   class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
            <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Tambah</button>
        </form>
        @error('name') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap gap-2">
        @forelse ($tags as $tag)
            <span wire:key="tag-{{ $tag->id }}" class="inline-flex items-center gap-2 rounded-full bg-white ring-1 ring-gray-200 px-3 py-1.5 text-sm">
                {{ $tag->name }}
                <span class="text-xs text-gray-400">{{ $tag->articles_count }}</span>
                <button wire:click="delete({{ $tag->id }})" wire:confirm="Hapus tag ini?" class="text-gray-300 hover:text-red-600">×</button>
            </span>
        @empty
            <p class="text-sm text-gray-400">Belum ada tag.</p>
        @endforelse
    </div>
</div>
