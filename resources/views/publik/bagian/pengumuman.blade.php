{{-- Pengumuman: kartu digeser ke samping, terbaru dan yang disematkan lebih dulu. Isi lengkap dibuka di pop-up. --}}
@php $warnaKartu = ['bg-white', 'bg-rose-muda', 'bg-oranye-muda']; @endphp
<section id="pengumuman" class="scroll-mt-20 py-12 sm:py-16" aria-labelledby="judul-pengumuman">
    <div class="wadah flex flex-col gap-5">
        @include('partials.kepala-bagian', ['id' => 'judul-pengumuman', 'label' => 'Info', 'judulHtml' => 'Info terbaru dari <span class="text-magenta-tua">panitia</span>'])

        @if ($pengumuman->isEmpty())
            @include('partials.kosong', ['ikon' => 'pengumuman', 'judul' => 'Belum ada pengumuman', 'teks' => 'Info terbaru dari panitia akan muncul di sini.'])
        @else
            <x-geser id="geser-pengumuman" label="Daftar pengumuman" kecepatan="50">
                <x-slot:kepala><p class="text-sm font-bold text-redup">{{ $pengumuman->count() }} pengumuman</p></x-slot:kepala>

                @foreach ($pengumuman as $item)
                    <a href="#pengumuman/{{ $item->slug }}" data-buka-dialog="dialog-pengumuman-{{ $item->id }}"
                       class="kartu-pop flex flex-col gap-2 p-4 transition-[translate,box-shadow] duration-150 hover:-translate-y-0.5 hover:shadow-pop-lg sm:p-5 {{ $warnaKartu[$loop->index % 3] }}">
                        <span class="flex flex-wrap items-center gap-2 text-xs font-bold">
                            @if ($item->disematkan)
                                <span class="inline-flex items-center gap-1 rounded-full border-2 border-tinta bg-magenta-tua px-2 py-0.5 text-white"><x-ikon name="pin" class="size-3.5" /> Disematkan</span>
                            @endif
                            <span class="text-redup">{{ $item->tanggal?->translatedFormat('j F Y') }}</span>
                        </span>
                        <span class="font-display text-lg leading-snug font-bold sm:text-xl">{{ $item->judul }}</span>
                        <span class="line-clamp-3 text-[15px] leading-relaxed text-redup">{{ $item->ringkasan }}</span>
                        <span class="mt-auto inline-flex items-center gap-1 pt-1 text-sm font-extrabold text-magenta-tua">Baca selengkapnya <x-ikon name="kanan" class="size-4" /></span>
                    </a>

                    @push('dialog')
                        @include('publik.dialog.pengumuman', ['item' => $item])
                    @endpush
                @endforeach
            </x-geser>
        @endif
    </div>
</section>
