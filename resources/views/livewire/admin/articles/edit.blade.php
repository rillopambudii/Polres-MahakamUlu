<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-serif text-2xl font-semibold">{{ $article ? 'Edit Artikel' : 'Tulis Artikel' }}</h1>
            <p class="text-sm text-gray-500">Isi konten lalu simpan sebagai draf atau kirim untuk direview.</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Kembali</a>
    </div>

    <form wire:submit="save" class="grid lg:grid-cols-3 gap-6">
        {{-- Kolom utama --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Judul</label>
                    <input type="text" wire:model.blur="title"
                           class="w-full rounded-lg border-gray-300 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="Judul artikel yang menarik…">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Slug <span class="text-gray-400 font-normal">(URL)</span></label>
                    <input type="text" wire:model="slug"
                           class="w-full rounded-lg border-gray-300 text-sm text-gray-600 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="otomatis-dari-judul">
                    @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Isi Artikel</label>
                    {{-- Trix di-bungkus wire:ignore agar tidak di-rerender Livewire --}}
                    <div wire:ignore>
                        <input id="trix-content" type="hidden" value="{!! $content !!}">
                        <trix-editor
                            input="trix-content"
                            class="trix-content prose max-w-none min-h-[300px] rounded-lg border border-gray-300 bg-white"
                            x-data
                            x-on:trix-change="$wire.set('content', $event.target.value, false)"
                        ></trix-editor>
                    </div>
                    @error('content') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Ringkasan <span class="text-gray-400 font-normal">(opsional, maks 160)</span></label>
                    <textarea wire:model="excerpt" rows="2" maxlength="160"
                              class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500"
                              placeholder="Dikosongkan = otomatis dari isi artikel"></textarea>
                    @error('excerpt') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- SEO --}}
            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 space-y-4">
                <h3 class="font-medium">SEO</h3>
                <div>
                    <label class="block text-sm font-medium mb-1">Meta Title</label>
                    <input type="text" wire:model="meta_title" maxlength="60"
                           class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500"
                           placeholder="Dikosongkan = pakai judul">
                    @error('meta_title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Meta Description</label>
                    <textarea wire:model="meta_description" rows="2" maxlength="160"
                              class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500"
                              placeholder="Dikosongkan = pakai ringkasan"></textarea>
                    @error('meta_description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            {{-- Foto Tambahan (galeri artikel) --}}
            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-medium">Foto Tambahan</h3>
                    <span class="text-xs text-gray-400">tampil di bawah isi artikel</span>
                </div>

                @if (! $article)
                    <p class="text-sm text-gray-400">Simpan artikel terlebih dahulu, lalu buka kembali untuk menambah foto.</p>
                @else
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="file" wire:model="newPhotos" multiple accept="image/jpeg,image/png,image/webp"
                               class="block text-xs text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm hover:file:bg-gray-200">
                        <button type="button" wire:click="uploadPhotos"
                                class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700"
                                wire:loading.attr="disabled" wire:target="newPhotos,uploadPhotos">
                            Unggah
                        </button>
                        <span wire:loading wire:target="newPhotos,uploadPhotos" class="text-xs text-gray-400">Memproses…</span>
                    </div>
                    @error('newPhotos') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('newPhotos.*') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                    @if ($photos->isNotEmpty())
                        <div class="grid sm:grid-cols-2 gap-4 pt-2">
                            @foreach ($photos as $p)
                                <div wire:key="ph-{{ $p->id }}" class="rounded-lg ring-1 ring-gray-200 overflow-hidden">
                                    <img src="{{ $p->url() }}" class="aspect-video w-full object-cover">
                                    <div class="p-2 space-y-2">
                                        <input type="text" value="{{ $p->caption }}"
                                               wire:change="saveCaption({{ $p->id }}, $event.target.value)"
                                               placeholder="Keterangan foto…"
                                               class="w-full rounded-md border-gray-300 text-xs focus:ring-brand-500 focus:border-brand-500">
                                        <button type="button" wire:click="removePhoto({{ $p->id }})" wire:confirm="Hapus foto ini?"
                                                class="text-xs font-medium text-red-600 hover:text-red-700">Hapus</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-gray-400">Belum ada foto tambahan.</p>
                    @endif
                @endif
            </div>
        </div>

        {{-- Sidebar form --}}
        <div class="space-y-5">
            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select wire:model.live="status" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                        <option value="draft">Draf</option>
                        @if ($canPublish)
                            <option value="published">Terbitkan sekarang</option>
                            <option value="scheduled">Jadwalkan</option>
                        @endif
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    @unless ($canPublish)
                        <p class="mt-1 text-xs text-gray-400">Simpan sebagai draf, lalu kirim untuk direview dari daftar artikel.</p>
                    @endunless
                </div>

                @if ($status === 'scheduled')
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Tayang</label>
                        <input type="datetime-local" wire:model="published_at"
                               class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                        @error('published_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                <button type="submit"
                        class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-700"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save">Simpan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>

            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 space-y-4">
                <label class="block text-sm font-medium">Kategori</label>
                <select wire:model="category_id" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                    <option value="">— Pilih kategori —</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Tags --}}
            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 space-y-3">
                <label class="block text-sm font-medium">Tag</label>
                <div class="flex gap-2">
                    <input type="text" wire:model="newTags" wire:keydown.enter.prevent="addNewTags"
                           class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500"
                           placeholder="ketik tag, pisah koma">
                    <button type="button" wire:click="addNewTags" class="rounded-lg bg-gray-100 px-3 text-sm hover:bg-gray-200">+</button>
                </div>
                @if (count($tagIds))
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($allTags->whereIn('id', $tagIds) as $t)
                            <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 text-brand-700 px-2 py-0.5 text-xs">
                                {{ $t->name }}
                                <button type="button" wire:click="$set('tagIds', {{ json_encode(array_values(array_diff($tagIds, [$t->id]))) }})" class="text-brand-400 hover:text-brand-700">×</button>
                            </span>
                        @endforeach
                    </div>
                @endif
                <p class="text-xs text-gray-400">Tag yang sama (typo beda) digabung otomatis lewat slug.</p>
            </div>

            {{-- Featured image --}}
            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5 space-y-3">
                <label class="block text-sm font-medium">Gambar Utama <span class="text-gray-400 font-normal">(16:9)</span></label>
                @if ($image)
                    <img src="{{ $image->temporaryUrl() }}" class="rounded-lg aspect-video object-cover w-full">
                @elseif ($existingImage)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($existingImage) }}" class="rounded-lg aspect-video object-cover w-full">
                @else
                    <div class="rounded-lg aspect-video bg-gray-100 grid place-items-center text-xs text-gray-400">Belum ada gambar</div>
                @endif
                <input type="file" wire:model="image" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm hover:file:bg-gray-200">
                <div wire:loading wire:target="image" class="text-xs text-gray-400">Mengunggah…</div>
                @error('image') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </form>
</div>
