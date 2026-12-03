{{-- Kartu kampus: logo (object-fit contain), jenis, nama, kota, dan jumlah alumni. Ketuk untuk membuka detail di pop-up. --}}
@php
    $warnaJenis = ['ptn' => 'bg-zaitun text-white', 'pts' => 'bg-magenta-tua text-white', 'politeknik' => 'bg-oranye text-tinta'][$k->jenis] ?? 'bg-krem-tua text-tinta';
@endphp
<a href="#kampus/{{ $k->slug }}" data-buka-dialog="dialog-kampus-{{ $k->id }}"
   data-item data-cari="{{ \Illuminate\Support\Str::lower($k->nama.' '.$k->singkatan.' '.$k->kota.' '.$k->provinsi) }}"
   data-jenis="{{ $k->jenis }}" data-provinsi="{{ $k->provinsi }}"
   class="kartu-pop group flex items-center gap-3.5 p-3.5 transition-[translate,box-shadow] duration-150 hover:-translate-y-0.5 hover:shadow-pop-lg">
    <img src="{{ $k->logo_url }}" alt="Logo {{ $k->nama }}" width="64" height="64" loading="lazy" decoding="async"
         class="size-16 shrink-0 rounded-2xl border-2 border-tinta bg-white object-contain p-1">
    <span class="flex min-w-0 flex-1 flex-col items-start gap-1">
        <span class="rounded-full px-2 py-px text-[11px] font-extrabold tracking-wider uppercase {{ $warnaJenis }}">{{ $k->jenis_label }}</span>
        <span class="font-display text-[17px] leading-snug font-semibold">{{ $k->nama }}</span>
        <span class="text-[13px] font-semibold text-redup">
            @if ($k->lokasi){{ $k->lokasi }}@endif
            @if ($k->relationLoaded('anggota') && $k->anggota->isNotEmpty())@if ($k->lokasi) · @endif{{ $k->anggota->count() }} alumni @endif
        </span>
    </span>
    <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-oranye-muda transition-colors group-hover:bg-oranye">
        <x-ikon name="kanan" class="size-4" />
    </span>
</a>
