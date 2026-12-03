{{-- Pesan saat daftar kosong. Di situs publik bergaya stiker, di panel admin tetap kartu biasa. --}}
@php $admin = request()->routeIs('admin.*'); @endphp
<div @class(['flex flex-col items-center gap-2 px-6 py-10 text-center', 'kartu' => $admin, 'kartu-pop bg-white' => ! $admin]) data-reveal>
    @if ($admin)
        <x-ikon :name="$ikon ?? 'cari'" class="size-8 text-zaitun-brand" />
    @else
        <span class="flex size-14 items-center justify-center rounded-full border-2 border-tinta bg-oranye-muda"><x-ikon :name="$ikon ?? 'cari'" class="size-7 text-tinta" /></span>
    @endif
    <p @class(['font-semibold', 'font-display text-lg' => ! $admin])>{{ $judul }}</p>
    @isset($teks)
        <p class="max-w-md text-sm text-redup">{{ $teks }}</p>
    @endisset
</div>
