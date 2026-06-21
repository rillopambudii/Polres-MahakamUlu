<div>
    <h1 class="font-serif text-2xl font-semibold mb-1">Audit Log</h1>
    <p class="text-sm text-gray-500 mb-6">Catatan perubahan penting pada artikel (siapa, kapan, apa).</p>

    <div class="rounded-xl bg-white ring-1 ring-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Objek</th>
                    <th class="px-4 py-3">Perubahan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($activities as $log)
                    <tr wire:key="log-{{ $log->id }}" class="align-top hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-500">{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $log->causer?->name ?? 'Sistem' }}</td>
                        <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $log->event ?? $log->description }}</span></td>
                        <td class="px-4 py-3 text-gray-500">{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</td>
                        <td class="px-4 py-3">
                            @php $old = $log->properties['old'] ?? []; $new = $log->properties['attributes'] ?? []; @endphp
                            @if ($new)
                                <ul class="text-xs space-y-0.5">
                                    @foreach ($new as $field => $value)
                                        <li>
                                            <span class="font-medium">{{ $field }}:</span>
                                            <span class="text-red-500 line-through">{{ \Illuminate\Support\Str::limit((string)($old[$field] ?? '—'), 30) }}</span>
                                            →
                                            <span class="text-green-600">{{ \Illuminate\Support\Str::limit((string) $value, 30) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-sm text-gray-400">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $activities->links() }}</div>
</div>
