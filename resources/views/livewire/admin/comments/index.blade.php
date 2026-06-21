<div>
    <h1 class="font-serif text-2xl font-semibold mb-1">Moderasi Komentar</h1>
    <p class="text-sm text-gray-500 mb-6">Komentar wajib disetujui manual sebelum tampil publik. Spam ditandai otomatis oleh filter.</p>

    {{-- Tabs status --}}
    <div class="flex flex-wrap gap-2 mb-5 text-sm">
        @foreach (['pending' => 'Menunggu', 'spam' => 'Spam', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label)
            <button wire:click="$set('status', '{{ $key }}')"
                    @class([
                        'rounded-full px-3 py-1.5 font-medium transition',
                        'bg-brand-600 text-white' => $status === $key,
                        'bg-white ring-1 ring-gray-200 text-gray-600 hover:bg-gray-50' => $status !== $key,
                    ])>
                {{ $label }}
                @isset($counts[$key])
                    <span class="ml-1 text-xs opacity-70">{{ $counts[$key] }}</span>
                @endisset
            </button>
        @endforeach
    </div>

    <div class="space-y-3">
        @forelse ($comments as $comment)
            <div wire:key="cm-{{ $comment->id }}" class="rounded-xl bg-white ring-1 ring-gray-200 p-4">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 text-sm">
                            <span class="font-medium">{{ $comment->name }}</span>
                            <span class="text-gray-400">·</span>
                            <span class="text-gray-400 text-xs">{{ $comment->created_at->diffForHumans() }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full
                                @class([
                                    'bg-amber-100 text-amber-800' => $comment->status === 'pending',
                                    'bg-red-100 text-red-800' => $comment->status === 'spam',
                                    'bg-green-100 text-green-800' => $comment->status === 'approved',
                                    'bg-gray-100 text-gray-600' => $comment->status === 'rejected',
                                ])">{{ ucfirst($comment->status) }}</span>
                        </div>
                        <p class="mt-1.5 text-sm text-gray-700">{{ $comment->content }}</p>
                        <p class="mt-2 text-xs text-gray-400">
                            pada "<a href="{{ $comment->article?->publicUrl() }}" class="hover:text-brand-600">{{ Str::limit($comment->article?->title, 50) }}</a>"
                            · {{ $comment->ip_address }}
                        </p>
                    </div>
                    <div class="flex flex-col items-end gap-1.5 text-xs shrink-0">
                        @if ($comment->status !== 'approved')
                            <button wire:click="setStatus({{ $comment->id }}, 'approved')" class="font-medium text-green-600 hover:text-green-700">Setujui</button>
                        @endif
                        @if ($comment->status !== 'spam')
                            <button wire:click="setStatus({{ $comment->id }}, 'spam')" class="font-medium text-red-600 hover:text-red-700">Tandai Spam</button>
                        @endif
                        @if ($comment->status !== 'rejected')
                            <button wire:click="setStatus({{ $comment->id }}, 'rejected')" class="font-medium text-gray-500 hover:text-gray-700">Tolak</button>
                        @endif
                        <button wire:click="delete({{ $comment->id }})" wire:confirm="Hapus komentar ini?" class="font-medium text-gray-400 hover:text-red-600">Hapus</button>
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Tidak ada komentar" message="Belum ada komentar pada kategori status ini." />
        @endforelse
    </div>

    <div class="mt-5">{{ $comments->links() }}</div>
</div>
