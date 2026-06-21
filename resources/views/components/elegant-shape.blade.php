@props([
    'width' => 400,
    'height' => 100,
    'rotate' => 0,
    'gradient' => 'from-white/10',
    'position' => '',
    'delay' => '0s',
])

{{-- Tiga lapis: rotate statis (luar) · entrance translateY (tengah) · float (dalam) --}}
<div class="absolute {{ $position }}" style="transform: rotate({{ $rotate }}deg);" aria-hidden="true">
    <div class="shape-in" style="animation-delay: {{ $delay }};">
        <div class="shape-float" style="width: {{ $width }}px; height: {{ $height }}px;">
            <div class="relative h-full w-full">
                <div class="absolute inset-0 rounded-full bg-gradient-to-r {{ $gradient }} to-transparent border-2 border-white/15 backdrop-blur-[2px]"
                     style="box-shadow: 0 8px 32px 0 rgba(255,255,255,0.08);"></div>
            </div>
        </div>
    </div>
</div>
