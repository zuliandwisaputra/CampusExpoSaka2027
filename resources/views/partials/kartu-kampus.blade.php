{{-- Kartu kampus: pita warna jenis (PTN hijau, PTS magenta, Politeknik oranye), logo miring seperti stiker,
     nama, lokasi, dan tumpukan foto alumni yang bisa ditanyai. Ketuk untuk membuka detail di pop-up. --}}
@php
    $warnaPita = ['ptn' => 'bg-zaitun', 'pts' => 'bg-magenta-tua', 'politeknik' => 'bg-oranye'][$k->jenis] ?? 'bg-krem-tua';
    $alumni = $k->relationLoaded('anggota') ? $k->anggota : collect();
@endphp
<a href="#kampus/{{ $k->slug }}" data-buka-dialog="dialog-kampus-{{ $k->id }}"
   data-item data-cari="{{ \Illuminate\Support\Str::lower($k->nama.' '.$k->singkatan.' '.$k->kota.' '.$k->provinsi) }}"
   data-jenis="{{ $k->jenis }}" data-provinsi="{{ $k->provinsi }}"
   class="kartu-pop group flex flex-col overflow-hidden transition-[translate,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-pop-lg">
    <span class="latar-titik flex h-14 items-start justify-end gap-2 border-b-2 border-tinta px-3 pt-2.5 {{ $warnaPita }}">
        @if ($k->singkatan)
            <span class="rounded-full border-2 border-tinta bg-krem px-2 py-px text-[11px] font-extrabold tracking-wider">{{ $k->singkatan }}</span>
        @endif
        <span class="rounded-full border-2 border-tinta bg-white px-2 py-px text-[11px] font-extrabold tracking-wider uppercase">{{ $k->jenis_label }}</span>
    </span>

    <span class="-mt-9 flex items-end gap-3 px-3.5">
        <img src="{{ $k->logo_url }}" alt="Logo {{ $k->nama }}" width="72" height="72" loading="lazy" decoding="async"
             class="size-[4.5rem] shrink-0 -rotate-3 rounded-2xl border-2 border-tinta bg-white object-contain p-1.5 shadow-pop-sm transition-transform duration-200 group-hover:rotate-2">
        @if ($k->lokasi)
            <span class="flex min-w-0 items-center gap-1 pb-1 text-[12.5px] font-bold text-redup">
                <x-ikon name="lokasi" class="size-3.5 shrink-0" /> <span class="truncate">{{ $k->lokasi }}</span>
            </span>
        @endif
    </span>

    <span class="px-3.5 pt-2.5 font-display text-lg leading-snug font-bold text-balance">{{ $k->nama }}</span>

    <span class="mt-auto flex items-center gap-2.5 px-3.5 pt-3 pb-3.5">
        @if ($alumni->isNotEmpty())
            <span aria-hidden="true" class="flex shrink-0 -space-x-2.5">
                @foreach ($alumni->take(3) as $a)
                    <img src="{{ $a->foto_url }}" alt="" width="32" height="32" loading="lazy" decoding="async" class="size-8 rounded-full border-2 border-tinta bg-foto object-cover">
                @endforeach
            </span>
            <span class="text-[13px] leading-tight font-bold">{{ $alumni->count() }} alumni <span class="font-semibold text-redup">siap ditanya</span></span>
        @else
            <span class="text-[13px] font-semibold text-redup">Lihat jurusan &amp; info masuk</span>
        @endif
        <span class="ml-auto flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-oranye-muda transition-colors group-hover:bg-oranye">
            <x-ikon name="kanan" class="size-4" />
        </span>
    </span>
</a>
