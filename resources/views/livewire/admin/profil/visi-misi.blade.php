<div class="max-w-3xl">
    <h1 class="font-serif text-2xl font-semibold mb-1">Visi & Misi</h1>
    <p class="text-sm text-gray-500 mb-6">Kelola visi dan misi yang tampil di halaman profil publik.</p>

    <form wire:submit="save" class="space-y-6">
        <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5">
            <label class="block text-sm font-medium mb-1">Visi</label>
            <textarea wire:model="visi" rows="3"
                      class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500"
                      placeholder="Tuliskan visi instansi…"></textarea>
            @error('visi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5">
            <div class="flex items-center justify-between mb-3">
                <label class="text-sm font-medium">Misi</label>
                <button type="button" wire:click="addMisi" class="text-sm font-medium text-brand-600 hover:text-brand-700">+ Tambah poin</button>
            </div>
            <div class="space-y-2">
                @foreach ($misi as $i => $m)
                    <div class="flex items-center gap-2" wire:key="misi-{{ $i }}">
                        <span class="shrink-0 h-6 w-6 rounded-full bg-brand-50 text-brand-600 grid place-items-center text-xs font-semibold">{{ $i + 1 }}</span>
                        <input type="text" wire:model="misi.{{ $i }}"
                               class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500"
                               placeholder="Poin misi…">
                        <button type="button" wire:click="removeMisi({{ $i }})" class="shrink-0 text-gray-400 hover:text-red-600" title="Hapus">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-700">Simpan</button>
            <a href="{{ route('profil.visi-misi') }}" target="_blank" class="text-sm text-gray-500 hover:text-gray-900">Lihat halaman publik →</a>
        </div>
    </form>
</div>
