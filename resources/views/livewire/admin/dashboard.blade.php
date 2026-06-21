<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-serif text-2xl font-semibold">Dashboard</h1>
            <p class="text-sm text-gray-500">Ringkasan aktivitas redaksi.</p>
        </div>
        @can('articles.create')
            <a href="{{ route('admin.articles.create') }}"
               class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Tulis Artikel
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach ([
            ['Total Artikel', $stats['total'], 'text-gray-900'],
            ['Terbit', $stats['published'], 'text-green-600'],
            ['Menunggu Review', $stats['pending'], 'text-amber-600'],
            ['Terjadwal', $stats['scheduled'], 'text-blue-600'],
        ] as [$label, $value, $color])
            <div class="rounded-xl bg-white ring-1 ring-gray-200 p-5">
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="mt-2 text-3xl font-semibold {{ $color }}">{{ $value }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="rounded-xl bg-white ring-1 ring-gray-200">
            <div class="px-5 py-4 border-b border-gray-100 font-medium">Artikel Terbaru</div>
            <ul class="divide-y divide-gray-100">
                @forelse ($recent as $a)
                    <li class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.articles.edit', $a) }}" class="font-medium truncate hover:text-brand-600 block">{{ $a->title }}</a>
                            <div class="text-xs text-gray-500">{{ $a->category?->name }} · {{ $a->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="shrink-0 text-xs px-2 py-0.5 rounded-full {{ $a->status->badgeClasses() }}">{{ $a->status->label() }}</span>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-gray-400">Belum ada artikel.</li>
                @endforelse
            </ul>
        </div>

        @can('articles.review')
            <div class="rounded-xl bg-white ring-1 ring-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 font-medium">Perlu Direview</div>
                <ul class="divide-y divide-gray-100">
                    @forelse ($pendingReview as $a)
                        <li class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.articles.edit', $a) }}" class="font-medium truncate hover:text-brand-600 block">{{ $a->title }}</a>
                                <div class="text-xs text-gray-500">oleh {{ $a->author?->name }}</div>
                            </div>
                            <a href="{{ route('admin.articles.edit', $a) }}" class="shrink-0 text-xs font-medium text-brand-600">Review →</a>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-gray-400">Tidak ada antrian review.</li>
                    @endforelse
                </ul>
            </div>
        @endcan
    </div>
</div>
