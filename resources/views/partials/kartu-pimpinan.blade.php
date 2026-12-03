{{-- Kartu khusus Project Officer (ketua acara) dan Vice Project Officer (wakil), beda dari kartu ketua divisi dan anggota:
     lebih besar, foto berbentuk gerbang taman dengan sinar di belakangnya, pita jabatan bermahkota, stiker bintang
     "Ketua acara"/"Wakil ketua", tiga bintang seperti di logo, dan tulisan PO/VPO besar sebagai hiasan. --}}
@php
    $po = $a->peran === 'po';
    $latar = $po ? 'bg-zaitun text-krem' : 'bg-magenta-tua text-white';
    $latarFoto = $po ? 'bg-rose' : 'bg-oranye-muda';
    $warnaSinar = $po ? '#5E6A2E' : '#B9507A';
    $stiker = $po ? ['Ketua', 'acara', 'bg-oranye'] : ['Wakil', 'ketua', 'bg-rose'];
    $peranTeks = $po ? 'Ketua pelaksana Campus Expo 2027' : 'Wakil ketua pelaksana Campus Expo 2027';
@endphp
<article class="kartu-pop relative isolate mt-5 overflow-hidden p-4 shadow-pop-lg sm:p-6 {{ $latar }}" data-reveal>
    {{-- Hiasan: sinar matahari dan tulisan PO/VPO raksasa --}}
    <span aria-hidden="true" class="pointer-events-none absolute -right-2 -bottom-7 -z-10 font-display text-[120px] leading-none font-bold tracking-tight opacity-10 select-none sm:text-[150px]">{{ $po ? 'PO' : 'VPO' }}</span>
    <x-hias jenis="kilau" class="absolute top-4 right-4 size-6 text-oranye" />

    {{-- Pita jabatan --}}
    <span class="mb-6 inline-flex -rotate-2 items-center gap-1.5 rounded-full border-2 border-tinta bg-oranye px-3 py-1 font-display text-[15px] font-bold tracking-wide text-tinta uppercase shadow-pop-sm">
        <x-ikon name="mahkota" class="size-[18px]" /> {{ $a->jabatan }}
    </span>

    <div class="flex items-center gap-4 sm:gap-6">
        <div class="relative w-[7.5rem] shrink-0 sm:w-36 lg:w-40">
            <div aria-hidden="true" class="sinar absolute -inset-6 -z-10 rounded-full" style="--sinar: {{ $warnaSinar }}"></div>
            <div class="aspect-[4/5] overflow-hidden rounded-t-full rounded-b-2xl border-2 border-tinta shadow-pop {{ $latarFoto }}">
                <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" width="600" height="600" loading="lazy" decoding="async" class="size-full object-cover">
            </div>
            <div aria-hidden="true" class="absolute -top-3.5 left-1/2 flex -translate-x-1/2 items-end">
                <x-hias jenis="bintang" class="size-5 -rotate-12 text-oranye" />
                <x-hias jenis="bintang" class="size-7 text-oranye" />
                <x-hias jenis="bintang" class="size-5 rotate-12 text-oranye" />
            </div>
            <span aria-hidden="true" class="absolute -bottom-4 -left-4 flex size-[3.9rem] -rotate-12 items-center justify-center text-tinta sm:size-[4.75rem]">
                <svg viewBox="0 0 100 100" class="absolute inset-0 size-full {{ $po ? 'text-oranye' : 'text-rose' }}">
                    <path d="M50 2l7.8 15.6L74 9.6l.5 17.4 17.4.5-8 16.2L99.5 50l-15.6 7.8 8 16.2-17.4.5-.5 17.4-16.2-8L50 98l-7.8-15.6L26 90.4l-.5-17.4-17.4-.5 8-16.2L.5 50l15.6-7.8-8-16.2 17.4-.5.5-17.4 16.2 8z"
                          fill="currentColor" stroke="#1F2410" stroke-width="2.5" stroke-linejoin="round" />
                </svg>
                <span class="relative flex flex-col items-center font-display text-[11px] leading-[1.05] font-bold uppercase sm:text-[13px]">
                    <span>{{ $stiker[0] }}</span><span>{{ $stiker[1] }}</span>
                </span>
            </span>
        </div>

        <div class="flex min-w-0 flex-1 flex-col items-start gap-1.5">
            <p class="text-[13px] font-bold sm:text-sm">{{ $peranTeks }}</p>
            <h3 class="font-display text-[23px] leading-[1.1] font-bold text-balance sm:text-[30px]">{{ $a->nama }}</h3>
            @if ($a->kampus)
                <a href="#kampus/{{ $a->kampus->slug }}" data-buka-dialog="dialog-kampus-{{ $a->kampus->id }}"
                   class="mt-0.5 inline-flex max-w-full items-start gap-1.5 rounded-2xl border-2 border-tinta bg-white px-2.5 py-1 text-[13px] leading-snug font-bold text-tinta shadow-pop-sm hover:bg-krem">
                    <x-ikon name="kampus" class="mt-px size-4 shrink-0" /> <span>{{ $a->kampus->nama }}</span>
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
    </div>

</article>
