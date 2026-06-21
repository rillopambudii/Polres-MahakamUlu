@props([
    'title' => 'Tidak ada data',
    'message' => '',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-gray-200 py-16 px-6 text-center']) }}>
    <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-full bg-gray-50 text-gray-300">
        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
        </svg>
    </div>
    <h3 class="font-serif text-lg font-semibold text-gray-700">{{ $title }}</h3>
    @if ($message)
        <p class="mt-1 text-sm text-gray-400">{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
