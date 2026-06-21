<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-serif text-2xl font-semibold">Artikel</h1>
            <p class="text-sm text-gray-500">Kelola dan terbitkan artikel.</p>
        </div>
        @can('articles.create')
            <a href="{{ route('admin.articles.create') }}"
               class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Tulis Artikel
            </a>
        @endcan
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input type="text" wire:model.live.debounce.400ms="search" placeholder="Cari judul…"
               class="rounded-lg border-gray-300 text-sm w-full sm:w-64 focus:ring-brand-500 focus:border-brand-500">
        <select wire:model.live="status" class="rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
            <option value="">Semua status</option>
            @foreach ($statuses as $s)
                <option value="{{ $s['value'] }}">{{ $s['label'] }}</option>
            @endforeach
        </select>
        @if ($authors->isNotEmpty())
            <select wire:model.live="author" class="rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500">
                <option value="">Semua penulis</option>
                @foreach ($authors as $a)
                    <option value="{{ $a->id }}">{{ $a->name }}</option>
                @endforeach
            </select>
        @endif
    </div>

    <div class="rounded-xl bg-white ring-1 ring-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3 hidden md:table-cell">Kategori</th>
                    <th class="px-4 py-3 hidden lg:table-cell">Penulis</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($articles as $article)
                    <tr wire:key="art-{{ $article->id }}" class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="font-medium hover:text-brand-600">{{ $article->title }}</a>
                            <div class="text-xs text-gray-400">{{ $article->published_at?->format('d M Y H:i') ?? $article->created_at->format('d M Y') }}</div>
                            @if ($article->status === \App\Enums\ArticleStatus::Rejected && $article->review_note)
                                <div class="mt-1 text-xs text-red-600">Catatan: {{ $article->review_note }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <span class="inline-flex items-center gap-1.5 text-xs">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $article->category?->color }}"></span>
                                {{ $article->category?->name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-gray-600">{{ $article->author?->name }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $article->status->badgeClasses() }}">{{ $article->status->label() }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2 text-xs">
                                @can('submitReview', $article)
                                    <button wire:click="submitReview({{ $article->id }})" class="font-medium text-amber-600 hover:text-amber-700">Kirim Review</button>
                                @endcan
                                @can('review', $article)
                                    @if ($article->status === \App\Enums\ArticleStatus::PendingReview)
                                        <button wire:click="approve({{ $article->id }})" class="font-medium text-green-600 hover:text-green-700">Setujui</button>
                                        <button wire:click="startReject({{ $article->id }})" class="font-medium text-red-600 hover:text-red-700">Tolak</button>
                                    @endif
                                @endcan
                                @can('publish', $article)
                                    @if (in_array($article->status, [\App\Enums\ArticleStatus::Draft, \App\Enums\ArticleStatus::Scheduled]))
                                        <button wire:click="publish({{ $article->id }})" class="font-medium text-green-600 hover:text-green-700">Terbitkan</button>
                                    @endif
                                    @if ($article->status === \App\Enums\ArticleStatus::Published)
                                        <button wire:click="archive({{ $article->id }})" class="font-medium text-gray-500 hover:text-gray-700">Arsip</button>
                                    @endif
                                @endcan
                                @can('update', $article)
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="font-medium text-brand-600 hover:text-brand-700">Edit</a>
                                @endcan
                                @can('delete', $article)
                                    <button wire:click="delete({{ $article->id }})" wire:confirm="Hapus artikel ini?" class="font-medium text-red-600 hover:text-red-700">Hapus</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-16 text-center">
                            <div class="text-gray-400">
                                <svg class="mx-auto h-10 w-10 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                <p class="text-sm font-medium">Belum ada artikel</p>
                                <p class="text-xs">Coba ubah filter atau tulis artikel baru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $articles->links() }}</div>

    {{-- Modal reject --}}
    @if ($rejectingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="font-serif text-lg font-semibold mb-1">Tolak Artikel</h3>
                <p class="text-sm text-gray-500 mb-4">Beri catatan revisi untuk penulis.</p>
                <textarea wire:model="rejectNote" rows="4"
                          class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand-500 focus:border-brand-500"
                          placeholder="Contoh: Mohon lengkapi data narasumber pada paragraf ke-2."></textarea>
                @error('rejectNote') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                <div class="mt-4 flex justify-end gap-2">
                    <button wire:click="$set('rejectingId', null)" class="rounded-lg px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">Batal</button>
                    <button wire:click="reject" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Kirim Penolakan</button>
                </div>
            </div>
        </div>
    @endif
</div>
