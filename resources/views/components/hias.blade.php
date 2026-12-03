{{-- Hiasan kecil ala stiker (bintang logo, kilau, daun, bunga, coretan). Murni dekorasi: disembunyikan dari pembaca layar.
     Warna isi mengikuti kelas teks (currentColor), garis tepi selalu warna tinta. --}}
@props(['jenis' => 'bintang'])
<svg {{ $attributes->merge(['class' => 'pointer-events-none shrink-0']) }} aria-hidden="true" focusable="false"
     viewBox="{{ $jenis === 'coret' ? '0 0 56 14' : '0 0 24 24' }}" fill="none">
    @switch($jenis)
        @case('bintang')
            <path d="M12 2.4l2.95 6.02 6.63.93-4.81 4.65 1.15 6.6L12 17.5l-5.92 3.1 1.15-6.6L2.42 9.35l6.63-.93z" fill="currentColor" stroke="#1F2410" stroke-width="1.6" stroke-linejoin="round" />
            @break
        @case('kilau')
            <path d="M12 1.5c.7 5.6 3.3 8.6 9.5 10.5-6.2 1.9-8.8 4.9-9.5 10.5-.7-5.6-3.3-8.6-9.5-10.5C8.7 10.1 11.3 7.1 12 1.5z" fill="currentColor" stroke="#1F2410" stroke-width="1.5" stroke-linejoin="round" />
            @break
        @case('daun')
            <path d="M3.5 20.5C3.5 10.6 9.6 3.5 20.5 3.5c0 10.9-7.1 17-17 17z" fill="currentColor" stroke="#1F2410" stroke-width="1.6" stroke-linejoin="round" />
            <path d="M3.5 20.5L14.5 9.5" stroke="#1F2410" stroke-width="1.6" stroke-linecap="round" />
            @break
        @case('bunga')
            <g fill="currentColor" stroke="#1F2410" stroke-width="1.4">
                <circle cx="12" cy="6.2" r="4.4" /><circle cx="17.5" cy="10.2" r="4.4" /><circle cx="15.4" cy="16.7" r="4.4" />
                <circle cx="8.6" cy="16.7" r="4.4" /><circle cx="6.5" cy="10.2" r="4.4" />
            </g>
            <circle cx="12" cy="12" r="3.6" fill="#F7921C" stroke="#1F2410" stroke-width="1.4" />
            @break
        @case('coret')
            <path d="M2 9c4.3-5.3 7.7-5.3 12 0s7.7 5.3 12 0 7.7-5.3 12 0 7.7 5.3 12 0" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" />
            @break
        @case('bulat')
            <circle cx="12" cy="12" r="9.5" fill="currentColor" stroke="#1F2410" stroke-width="1.6" />
            @break
    @endswitch
</svg>
