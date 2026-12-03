{{-- Galeri: tiap album jadi satu baris foto yang digeser ke samping. --}}
<x-gelombang warna="text-krem" latar="bg-zaitun" balik />
<section id="galeri" class="relative scroll-mt-20 overflow-hidden py-12 sm:py-16" aria-labelledby="judul-galeri">
    <x-hias jenis="kilau" class="absolute top-10 right-[6%] size-9 text-magenta" />
    <div class="wadah flex flex-col gap-8">
        @include('partials.kepala-bagian', [
            'id' => 'judul-galeri', 'label' => 'Galeri', 'warnaLabel' => 'bg-zaitun-muda',
            'judulHtml' => 'Momen <span class="text-magenta-tua">Campus Expo</span>',
            'pengantar' => 'Foto persiapan dan hari H Campus Expo, dikelompokkan per album.',
        ])

        @forelse ($album as $item)
            <x-geser id="geser-album-{{ $item->id }}" label="Foto album {{ $item->judul }}" kolom="geser-foto">
                <x-slot:kepala>
                    <h3 class="font-display text-xl font-bold sm:text-2xl">{{ $item->judul }}</h3>
                    <p class="text-sm font-semibold text-redup">{{ $item->tanggal?->translatedFormat('j F Y') }}@if ($item->tanggal) · @endif{{ $item->foto->count() }} foto</p>
                </x-slot:kepala>

                @foreach ($item->foto as $foto)
                    <a href="{{ $foto->url }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl border-2 border-tinta bg-foto shadow-pop-sm transition-[translate,box-shadow] duration-150 hover:-translate-y-0.5 hover:shadow-pop">
                        <img src="{{ $foto->thumb_url }}" alt="{{ $foto->keterangan ?: 'Foto '.$item->judul }}" width="600" height="450" loading="lazy" decoding="async"
                             class="aspect-[4/3] w-full object-cover">
                    </a>
                @endforeach
            </x-geser>
        @empty
            @include('partials.kosong', ['ikon' => 'galeri', 'judul' => 'Belum ada foto', 'teks' => 'Dokumentasi akan diunggah panitia setelah acara.'])
        @endforelse
    </div>
</section>
