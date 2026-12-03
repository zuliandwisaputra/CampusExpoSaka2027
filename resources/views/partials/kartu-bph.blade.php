{{-- Kartu sekretaris dan bendahara (Badan Pengurus Harian) bergaya ID card panitia: klip tali di atas,
     pita warna (sekretaris pink, bendahara oranye), foto bulat, jabatan, nama, dan kampus. --}}
@php
    $sekretaris = $a->peran === 'sekretaris';
    $pita = $sekretaris ? 'bg-rose' : 'bg-oranye';
@endphp
<article class="kartu-pop relative mt-3 flex flex-col items-center text-center transition-[translate,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-pop-lg" data-reveal>
    {{-- Klip tali ID card --}}
    <span aria-hidden="true" class="absolute -top-3 left-1/2 z-10 flex h-6 w-14 -translate-x-1/2 items-center justify-center rounded-lg border-2 border-tinta bg-krem-tua">
        <span class="h-1.5 w-7 rounded-full border-2 border-tinta bg-white"></span>
    </span>

    <div class="latar-titik relative h-14 w-full rounded-t-[22px] border-b-2 border-tinta {{ $pita }}">
        <x-hias jenis="kilau" class="absolute top-2.5 right-3 size-4 text-white" />
    </div>

    <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" width="600" height="600" loading="lazy" decoding="async"
         class="relative -mt-9 size-[4.5rem] rounded-full border-2 border-tinta bg-foto object-cover ring-4 ring-white sm:size-20">

    <div class="flex flex-1 flex-col items-center gap-1 px-3 pt-2 pb-4">
        <span class="rounded-full border-2 border-tinta px-2 py-px text-[11px] font-extrabold tracking-wider uppercase {{ $pita }}">{{ $a->jabatan }}</span>
        <h3 class="font-display text-[17px] leading-tight font-bold text-balance">{{ $a->nama }}</h3>
        @if ($a->kampus)
            <a href="#kampus/{{ $a->kampus->slug }}" data-buka-dialog="dialog-kampus-{{ $a->kampus->id }}" class="text-[12.5px] leading-snug font-bold text-magenta-tua hover:underline">{{ $a->kampus->nama }}</a>
        @else
            <span class="text-[12.5px] font-bold text-redup">Kampus menyusul</span>
        @endif
    </div>
</article>
