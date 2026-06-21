<x-public-layout :title="'Pejabat Utama'" :description="'Pejabat Utama Polres Mahakam Ulu'">
    @php
        $officials = \App\Models\Official::orderBy('sort_order')->orderBy('id')->get();
    @endphp

    <x-page-header
        badge="Profil"
        title="Pejabat Utama"
        subtitle="Jajaran pejabat utama Polres Mahakam Ulu." />

    <div class="mx-auto max-w-6xl px-4 sm:px-6 py-12 lg:py-16">
        @if ($officials->isNotEmpty())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($officials as $o)
                    <div class="rounded-2xl bg-white ring-1 ring-gray-200 overflow-hidden text-center">
                        <div class="aspect-[4/5] bg-gray-100">
                            @if ($o->photoUrl())
                                <img src="{{ $o->photoUrl() }}" alt="{{ $o->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full grid place-items-center text-gray-300">
                                    <svg class="h-16 w-16" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="font-serif text-lg font-semibold">{{ $o->name }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $o->position }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state title="Data pejabat belum tersedia" message="Informasi pejabat utama akan ditampilkan di sini." />
        @endif
    </div>
</x-public-layout>
