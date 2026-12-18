{{-- FAQ: pertanyaan umum, tampil buka-tutup. --}}
<section id="faq" class="relative scroll-mt-20 pt-4 pb-14 sm:pb-20" aria-labelledby="judul-faq">
    <div class="wadah grid gap-6 lg:grid-cols-[0.8fr_1.2fr] lg:gap-10">
        <div class="flex flex-col gap-4">
            @include('partials.kepala-bagian', [
                'id' => 'judul-faq', 'label' => 'FAQ', 'warnaLabel' => 'bg-rose',
                'judulHtml' => 'Yang sering <span class="text-magenta-tua">ditanyakan</span>',
            ])
            <p class="text-[15px] leading-relaxed text-redup" data-reveal>Masih ada pertanyaan?
                <a href="#pesan" class="font-extrabold text-magenta-tua underline decoration-2 underline-offset-2 hover:text-tinta">Kirim pesan anonim</a>
                @if ($p['instagram'])
                    atau hubungi panitia lewat Instagram
                    <a href="https://www.instagram.com/{{ $p['instagram'] }}/" target="_blank" rel="noopener noreferrer" class="font-extrabold text-magenta-tua underline decoration-2 underline-offset-2 hover:text-tinta">{{ '@'.$p['instagram'] }}</a>.
                @endif
            </p>
        </div>

        <div class="flex flex-col gap-3">
            @forelse ($faq as $item)
                <details class="kartu-pop group overflow-hidden open:bg-oranye-muda" data-reveal @if ($loop->first) open @endif>
                    <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 font-display text-[17px] font-semibold sm:px-5 [&::-webkit-details-marker]:hidden">
                        <span>{{ $item->pertanyaan }}</span>
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-white transition-transform duration-200 group-open:rotate-90">
                            <x-ikon name="kanan" class="size-[18px]" />
                        </span>
                    </summary>
                    <div class="isi-teks border-t-2 border-dashed border-tinta/25 px-4 pt-3 pb-4 text-[15px] text-tinta sm:px-5">
                        {{ \App\Support\Teks::paragraf($item->jawaban) }}
                    </div>
                </details>
            @empty
                @include('partials.kosong', ['ikon' => 'tanya', 'judul' => 'Belum ada pertanyaan'])
            @endforelse
        </div>
    </div>
</section>
