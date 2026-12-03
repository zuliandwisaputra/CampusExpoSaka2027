{{-- Kartu anggota: foto 1:1 (object-fit cover), jabatan, nama, kampus, jurusan, angkatan, divisi.
     Warna label mengikuti peran: pimpinan oranye, BPH pink, ketua divisi hijau, anggota polos.
     Ikon Instagram/LinkedIn hanya muncul kalau datanya diisi, dan dibuka di tab baru. --}}
@php
    $warnaPeran = match ($a->peran) {
        'po', 'vpo' => 'bg-oranye text-tinta',
        'sekretaris', 'bendahara' => 'bg-rose text-tinta',
        'ketua' => 'bg-zaitun text-white',
        default => 'bg-krem-tua text-tinta',
    };
@endphp
<article class="kartu-pop flex flex-col overflow-hidden"
    @if ($daftar ?? false) data-item data-cari="{{ \Illuminate\Support\Str::lower($a->nama) }}" data-kampus="{{ $a->kampus_id }}" data-divisi="{{ $a->divisi_id }}" @endif>
    <div class="relative border-b-2 border-tinta">
        <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" width="600" height="600" loading="lazy" decoding="async"
             class="aspect-square w-full bg-foto object-cover">
        <span class="absolute bottom-2 left-2 inline-flex max-w-[calc(100%-1rem)] items-center gap-1 rounded-full border-2 border-tinta px-2 py-0.5 text-[11px] font-extrabold {{ $warnaPeran }}">
            @if ($a->is_pimpinan)<x-ikon name="mahkota" class="size-3.5 shrink-0" />@endif
            <span class="truncate">{{ $a->jabatan }}</span>
        </span>
    </div>
    <div class="flex flex-1 flex-col gap-1 p-3 sm:p-4">
        <h3 class="font-display text-[17px] leading-snug font-semibold">{{ $a->nama }}</h3>
        @if ($a->kampus)
            <a href="#kampus/{{ $a->kampus->slug }}" data-buka-dialog="dialog-kampus-{{ $a->kampus->id }}" class="text-[13px] leading-snug font-semibold text-redup underline-offset-2 hover:underline">{{ $a->kampus->nama }}</a>
        @endif
        @if ($a->jurusan || $a->angkatan)
            <span class="text-xs text-redup">{{ collect([$a->jurusan, $a->angkatan ? 'Angkatan '.$a->angkatan : null])->filter()->implode(' · ') }}</span>
        @endif
        @if (($tampilDivisi ?? true) && $a->divisi)
            <span class="text-xs font-bold text-zaitun">{{ $a->divisi->nama }}</span>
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
