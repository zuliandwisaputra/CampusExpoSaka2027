{{-- Isi lengkap pengumuman di pop-up. Alamat #pengumuman/{slug} langsung membukanya. --}}
<dialog id="dialog-pengumuman-{{ $item->id }}" data-hash="pengumuman/{{ $item->slug }}" class="dialog" aria-labelledby="dialog-pengumuman-{{ $item->id }}-judul">
    <div class="flex max-h-[inherit] flex-col">
        <div class="flex items-start gap-3 border-b-2 border-tinta bg-oranye-muda p-4 sm:p-5">
            <div class="min-w-0 flex-1">
                <p class="flex flex-wrap items-center gap-2 text-xs font-bold">
                    @if ($item->disematkan)
                        <span class="inline-flex items-center gap-1 rounded-full border-2 border-tinta bg-magenta-tua px-2 py-0.5 text-white"><x-ikon name="pin" class="size-3.5" /> Disematkan</span>
                    @endif
                    <span class="text-redup">{{ $item->tanggal?->translatedFormat('l, j F Y') }}</span>
                </p>
                <h3 id="dialog-pengumuman-{{ $item->id }}-judul" class="mt-1.5 font-display text-2xl leading-tight font-bold sm:text-[28px]">{{ $item->judul }}</h3>
            </div>
            <button type="button" data-tutup-dialog class="flex size-11 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-white hover:bg-krem-tua" aria-label="Tutup">
                <x-ikon name="x" />
            </button>
        </div>
        <div class="flex flex-col gap-4 overflow-y-auto p-4 sm:p-5">
            <div class="isi-teks text-[16px]">{{ \App\Support\Teks::paragraf($item->isi) }}</div>
            <a href="https://wa.me/?text={{ rawurlencode($item->judul.' — '.route('beranda').'#pengumuman/'.$item->slug) }}" target="_blank" rel="noopener noreferrer" class="tombol-pop self-start bg-[#1F7A47] text-white hover:bg-[#17633A]">
                <x-ikon name="bagikan" /> Bagikan ke WhatsApp
            </a>
        </div>
    </div>
</dialog>
