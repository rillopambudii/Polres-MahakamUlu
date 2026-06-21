<x-public-layout :title="'Visi & Misi'" :description="'Visi dan Misi Polres Mahakam Ulu'">
    @php
        $visi = \App\Models\Setting::get('profil.visi');
        $misi = json_decode((string) \App\Models\Setting::get('profil.misi', '[]'), true) ?: [];
    @endphp

    <x-page-header
        badge="Profil"
        title="Visi & Misi"
        subtitle="Arah dan komitmen pelayanan Polres Mahakam Ulu." />

    <div class="mx-auto max-w-3xl px-4 sm:px-6 py-12 lg:py-16 space-y-10">
        <div>
            <h2 class="font-serif text-2xl font-semibold mb-3">Visi</h2>
            @if ($visi)
                <blockquote class="border-l-4 border-accent pl-5 text-lg text-gray-700 font-serif italic leading-relaxed">
                    {{ $visi }}
                </blockquote>
            @else
                <p class="text-gray-400 italic">Visi belum diisi.</p>
            @endif
        </div>

        <div>
            <h2 class="font-serif text-2xl font-semibold mb-3">Misi</h2>
            @if (count($misi))
                <ul class="space-y-3 text-gray-700">
                    @foreach ($misi as $i => $m)
                        <li class="flex gap-3">
                            <span class="shrink-0 h-6 w-6 rounded-full bg-brand-50 text-brand-600 grid place-items-center text-sm font-semibold">{{ $i + 1 }}</span>
                            <span>{{ $m }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-400 italic">Misi belum diisi.</p>
            @endif
        </div>
    </div>
</x-public-layout>
