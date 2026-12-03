{{-- Kartu khusus Project Officer (ketua acara) dan Vice Project Officer (wakil), beda dari kartu ketua divisi dan anggota:
     lebih besar, foto berbentuk gerbang taman, pita jabatan bermahkota, dan tiga bintang seperti di logo. --}}
@php
    $po = $a->peran === 'po';
    $latar = $po ? 'bg-zaitun text-krem' : 'bg-magenta-tua text-white';
    $latarFoto = $po ? 'bg-rose' : 'bg-oranye-muda';
    $peranTeks = $po ? 'Ketua pelaksana Campus Expo 2027' : 'Wakil ketua pelaksana Campus Expo 2027';
@endphp
<article class="kartu-pop relative mt-4 flex items-center gap-4 p-4 pt-8 shadow-pop-lg sm:gap-6 sm:p-6 sm:pt-9 {{ $latar }}" data-reveal>
    <span class="absolute -top-4 left-4 inline-flex -rotate-2 items-center gap-1.5 rounded-full border-2 border-tinta bg-oranye px-3 py-1 font-display text-[15px] font-bold tracking-wide text-tinta uppercase shadow-pop-sm sm:left-6">
        <x-ikon name="mahkota" class="size-[18px]" /> {{ $a->jabatan }}
    </span>

    <div class="relative w-28 shrink-0 sm:w-36 lg:w-40">
        <div class="aspect-[4/5] overflow-hidden rounded-t-full rounded-b-2xl border-2 border-tinta {{ $latarFoto }}">
            <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" width="600" height="600" loading="lazy" decoding="async" class="size-full object-cover">
        </div>
        <div aria-hidden="true" class="absolute -top-3 left-1/2 flex -translate-x-1/2 items-end">
            <x-hias jenis="bintang" class="size-5 -rotate-12 text-oranye" />
            <x-hias jenis="bintang" class="size-7 text-oranye" />
            <x-hias jenis="bintang" class="size-5 rotate-12 text-oranye" />
        </div>
    </div>

    <div class="flex min-w-0 flex-1 flex-col items-start gap-1.5">
        <p class="text-[13px] font-bold sm:text-sm">{{ $peranTeks }}</p>
        <h3 class="font-display text-[22px] leading-tight font-bold text-balance sm:text-[28px]">{{ $a->nama }}</h3>
        @if ($a->kampus)
            <a href="#kampus/{{ $a->kampus->slug }}" data-buka-dialog="dialog-kampus-{{ $a->kampus->id }}"
               class="mt-0.5 inline-flex max-w-full items-center gap-1.5 rounded-full border-2 border-tinta bg-white px-2.5 py-1 text-[13px] font-bold text-tinta hover:bg-krem">
                <x-ikon name="kampus" class="size-4 shrink-0" /> <span class="truncate">{{ $a->kampus->nama }}</span>
            </a>
        @endif
        @if ($a->jurusan || $a->angkatan)
            <span class="text-[13px] font-semibold">{{ collect([$a->jurusan, $a->angkatan ? 'Angkatan '.$a->angkatan : null])->filter()->implode(' · ') }}</span>
        @endif
        @if ($a->instagram || $a->linkedin)
            <div class="flex gap-2 pt-1">
                @if ($a->instagram)
                    <a href="{{ $a->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $a->nama }}"
                       class="flex size-11 items-center justify-center rounded-full border-2 border-tinta bg-white text-tinta hover:bg-rose-muda"><x-ikon name="instagram" /></a>
                @endif
                @if ($a->linkedin)
                    <a href="{{ $a->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn {{ $a->nama }}"
                       class="flex size-11 items-center justify-center rounded-full border-2 border-tinta bg-white text-tinta hover:bg-rose-muda"><x-ikon name="linkedin" /></a>
                @endif
            </div>
        @endif
    </div>
</article>
