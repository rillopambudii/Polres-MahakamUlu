@props([
    'class' => 'h-9 w-9',
    'fallback' => 'bg-ink', // warna kotak placeholder sebelum logo diunggah
])

@php
    // Cari file logo di public/images/ — pakai format pertama yang ditemukan.
    $exts = ['svg', 'png', 'webp', 'jpg', 'jpeg'];
    $found = collect($exts)->first(fn ($e) => file_exists(public_path("images/logo.$e")));
@endphp

@if ($found)
    {{-- ?v=mtime supaya browser otomatis ambil versi baru saat logo diganti --}}
    <img src="{{ asset("images/logo.$found") }}?v={{ filemtime(public_path("images/logo.$found")) }}"
         alt="Logo {{ config('app.name') }}"
         {{ $attributes->merge(['class' => $class.' object-contain']) }}>
@else
    {{-- Placeholder sebelum logo diunggah --}}
    <span {{ $attributes->merge(['class' => $class.' rounded-lg '.$fallback]) }}></span>
@endif
