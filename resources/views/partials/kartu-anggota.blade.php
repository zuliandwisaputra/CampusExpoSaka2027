{{-- Kartu anggota bergaya kartu koleksi: pita warna divisi di atas, foto dalam bingkai di latar bertitik,
     stiker jabatan miring (pimpinan oranye bermahkota, BPH pink, ketua divisi hijau berbendera, anggota putih),
     lalu nama, kampus, jurusan/angkatan. Ikon Instagram/LinkedIn hanya muncul kalau datanya diisi. --}}
@php
    $warna = $a->divisi?->warna ?? ['pita' => 'bg-zaitun text-krem', 'muda' => 'bg-zaitun-muda'];
    [$warnaStiker, $ikonStiker] = match ($a->peran) {
        'po', 'vpo' => ['bg-oranye text-tinta', 'mahkota'],
        'sekretaris', 'bendahara' => ['bg-rose text-tinta', 'kilau'],
        'ketua' => ['bg-zaitun text-white', 'bendera'],
        default => ['bg-white text-tinta', null],
    };
@endphp
<article class="kartu-pop group flex flex-col overflow-hidden transition-[translate,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-pop-lg"
    @if ($daftar ?? false) data-item data-cari="{{ \Illuminate\Support\Str::lower($a->nama) }}" data-kampus="{{ $a->kampus_id }}" data-divisi="{{ $a->divisi_id }}" @endif>
    @if (($tampilDivisi ?? true) && $a->divisi)
        <div class="flex items-center justify-between gap-2 border-b-2 border-tinta px-3 py-1.5 {{ $warna['pita'] }}">
            <span class="truncate text-[11px] font-extrabold tracking-[0.06em] uppercase">{{ $a->divisi->nama_pendek }}</span>
            <x-hias jenis="bintang" class="hidden size-4 shrink-0 text-white sm:block" />
        </div>
    @endif

    <div class="latar-titik relative border-b-2 border-tinta p-2.5 pb-4 {{ $warna['muda'] }}">
        <div class="overflow-hidden rounded-2xl border-2 border-tinta bg-foto transition-transform duration-200 group-hover:-rotate-2">
            <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" width="600" height="600" loading="lazy" decoding="async"
                 class="aspect-square w-full object-cover">
        </div>
        <span class="absolute -bottom-3.5 left-2 inline-flex max-w-[calc(100%-1rem)] -rotate-3 items-center gap-1 rounded-full border-2 border-tinta px-2.5 py-0.5 text-[11px] leading-tight font-extrabold shadow-pop-sm {{ $warnaStiker }}">
            @if ($ikonStiker)
                @if ($ikonStiker === 'kilau')
                    <x-hias jenis="kilau" class="size-3.5 shrink-0 text-white" />
                @else
                    <x-ikon :name="$ikonStiker" class="size-3.5 shrink-0" />
                @endif
            @endif
            <span>{{ $a->jabatan }}</span>
        </span>
    </div>

    <div class="flex flex-1 flex-col gap-1.5 px-3 pt-5 pb-3 sm:px-3.5">
        <h3 class="font-display text-[17px] leading-tight font-bold text-balance">{{ $a->nama }}</h3>
        @if ($a->kampus)
            <a href="#kampus/{{ $a->kampus->slug }}" data-buka-dialog="dialog-kampus-{{ $a->kampus->id }}"
               class="inline-flex items-start gap-1 text-[12.5px] leading-snug font-bold text-magenta-tua hover:underline">
                <x-ikon name="kampus" class="mt-px size-3.5 shrink-0" /> <span>{{ $a->kampus->nama }}</span>
            </a>
        @else
            <span class="inline-flex items-center gap-1 text-[12.5px] font-bold text-redup"><x-ikon name="kampus" class="size-3.5 shrink-0" /> Kampus menyusul</span>
        @endif
        @if ($a->jurusan || $a->angkatan)
            <span class="text-xs font-semibold text-redup">{{ collect([$a->jurusan, $a->angkatan ? 'Angkatan '.$a->angkatan : null])->filter()->implode(' · ') }}</span>
        @endif

        @if ($a->instagram || $a->linkedin)
            <div class="mt-auto flex gap-2 pt-2">
                @if ($a->instagram)
                    <a href="{{ $a->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $a->nama }}"
                       class="flex size-11 items-center justify-center rounded-full border-2 border-tinta bg-rose-muda text-tinta transition-colors duration-200 hover:bg-rose">
                        <x-ikon name="instagram" />
                    </a>
                @endif
                @if ($a->linkedin)
                    <a href="{{ $a->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn {{ $a->nama }}"
                       class="flex size-11 items-center justify-center rounded-full border-2 border-tinta bg-rose-muda text-tinta transition-colors duration-200 hover:bg-rose">
                        <x-ikon name="linkedin" />
                    </a>
                @endif
            </div>
        @endif
    </div>
</article>
