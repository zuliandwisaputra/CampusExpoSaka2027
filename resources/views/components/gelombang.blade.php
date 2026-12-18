{{-- Pembatas bergelombang di antara dua bagian. $warna: warna bagian berikutnya (kelas teks),
     $latar: warna bagian sebelumnya (kelas latar). Garis tepi tinta supaya serasi dengan gaya stiker. --}}
@props(['warna' => 'text-krem', 'latar' => 'bg-krem', 'balik' => false])
<div aria-hidden="true" {{ $attributes->merge(['class' => "relative -mb-px h-7 sm:h-11 {$latar}"]) }}>
    <svg class="absolute inset-0 size-full {{ $warna }} {{ $balik ? '-scale-x-100' : '' }}" viewBox="0 0 1440 48" preserveAspectRatio="none" focusable="false">
        <path d="M0 26C120 8 240 8 360 22s240 26 360 12 240-30 360-24 240 26 360 18v20H0z" fill="currentColor" />
        <path d="M0 26C120 8 240 8 360 22s240 26 360 12 240-30 360-24 240 26 360 18" fill="none" stroke="#1F2410" stroke-width="2.5" vector-effect="non-scaling-stroke" />
    </svg>
</div>
