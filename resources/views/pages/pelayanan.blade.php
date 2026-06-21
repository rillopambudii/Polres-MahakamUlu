<x-public-layout :title="'Pelayanan Kepolisian'" :description="'Layanan publik Polres Mahakam Ulu'">
    <x-page-header
        badge="Home · Pelayanan"
        title="Pelayanan Kepolisian"
        subtitle="Layanan publik yang disediakan Polres Mahakam Ulu untuk masyarakat." />

    <div class="mx-auto max-w-6xl px-4 sm:px-6 py-12 lg:py-16">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $layanan = [
                    ['SKCK', 'Penerbitan Surat Keterangan Catatan Kepolisian.'],
                    ['SIM', 'Pembuatan & perpanjangan Surat Izin Mengemudi.'],
                    ['STNK / Samsat', 'Layanan pengesahan & perpanjangan kendaraan.'],
                    ['Pengaduan Masyarakat', 'Sampaikan laporan & pengaduan ke Polres.'],
                    ['SP2HP', 'Surat Pemberitahuan Perkembangan Hasil Penyidikan.'],
                    ['Izin Keramaian', 'Pengurusan izin kegiatan & keramaian.'],
                ];
            @endphp
            @foreach ($layanan as [$nama, $desc])
                <div class="group rounded-2xl bg-white ring-1 ring-gray-200 p-6 transition hover:shadow-lg hover:ring-brand-200">
                    <div class="h-10 w-10 rounded-xl bg-brand-50 text-brand-600 grid place-items-center mb-4">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </div>
                    <h3 class="font-serif text-lg font-semibold">{{ $nama }}</h3>
                    <p class="mt-1.5 text-sm text-gray-500">{{ $desc }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-10 rounded-2xl border border-dashed border-gray-200 p-6 text-sm text-gray-400 text-center">
            Konten & alur tiap layanan dapat dilengkapi sesuai kebutuhan instansi.
        </div>
    </div>
</x-public-layout>
