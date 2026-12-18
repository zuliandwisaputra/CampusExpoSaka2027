{{-- Kepala setiap bagian: label stiker miring, judul besar Fredoka, dan pengantar.
     $warnaLabel: kelas latar label (bawaan oranye). $gelap: true untuk bagian berlatar gelap. --}}
@php $gelap = $gelap ?? false; @endphp
<div class="flex flex-col gap-3" data-reveal>
    <span class="label-stiker {{ $warnaLabel ?? '' }}">
        <x-hias jenis="kilau" class="size-3.5 text-white" /> {{ $label }}
    </span>
    <h2 id="{{ $id }}" @class(['judul-bagian max-w-3xl', 'text-krem' => $gelap])>{!! $judulHtml ?? e($judul) !!}</h2>
    @isset($pengantar)
        <p @class(['max-w-2xl text-base leading-relaxed sm:text-[17px]', 'text-redup' => ! $gelap, 'text-krem/90' => $gelap])>{{ $pengantar }}</p>
    @endisset
</div>
