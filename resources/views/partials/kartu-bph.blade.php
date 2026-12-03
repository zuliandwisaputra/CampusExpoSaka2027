{{-- Kartu ringkas sekretaris dan bendahara (Badan Pengurus Harian). --}}
<article class="kartu-pop flex items-center gap-3 p-3 sm:p-4" data-reveal>
    <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" width="600" height="600" loading="lazy" decoding="async"
         class="size-16 shrink-0 rounded-full border-2 border-tinta bg-foto object-cover">
    <div class="flex min-w-0 flex-col items-start gap-0.5">
        <span class="rounded-full border-2 border-tinta bg-rose px-2 py-px text-[11px] font-extrabold tracking-wider uppercase">{{ $a->jabatan }}</span>
        <h3 class="font-display text-[17px] leading-snug font-semibold">{{ $a->nama }}</h3>
        @if ($a->kampus)
            <a href="#kampus/{{ $a->kampus->slug }}" data-buka-dialog="dialog-kampus-{{ $a->kampus->id }}" class="text-[13px] leading-snug font-semibold text-redup underline-offset-2 hover:underline">{{ $a->kampus->nama }}</a>
        @else
            <span class="text-[13px] font-semibold text-redup">Kampus menyusul</span>
        @endif
    </div>
</article>
