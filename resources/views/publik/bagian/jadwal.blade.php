{{-- Jadwal: rundown per hari dalam tab (Hari 1, Hari 2). Tanpa JavaScript semua hari tampil berurutan. --}}
@php
    $perHari = $jadwal->groupBy(fn ($j) => $j->tanggal?->toDateString() ?? '');
    $hariIni = now()->toDateString();
    $pilihan = $perHari->has($hariIni) ? $hariIni : $perHari->keys()->first();
    $pakaiTab = $perHari->count() > 1;
    $jamItem = fn ($j) => str_replace(':', '.', $j->jam);
@endphp
<section id="jadwal" class="scroll-mt-20 py-14 sm:py-20" aria-labelledby="judul-jadwal">
    <div class="wadah flex flex-col gap-6">
        @include('partials.kepala-bagian', [
            'id' => 'judul-jadwal', 'label' => 'Jadwal', 'warnaLabel' => 'bg-rose',
            'judulHtml' => 'Rundown <span class="text-magenta-tua">'.preg_replace('/(\S+–\S+)/u', '<span class="whitespace-nowrap">$1</span>', e(\App\Models\Pengaturan::labelTanggal())).'</span>',
            'pengantar' => 'Rundown sementara di '.$p['lokasi'].'. Jam masih bisa berubah, jadi cek lagi menjelang hari H.',
        ])

        @if ($jadwal->isEmpty())
            @include('partials.kosong', ['ikon' => 'jam', 'judul' => 'Rundown segera diumumkan', 'teks' => 'Panitia sedang menyusun jam acara. Cek lagi bagian ini atau Instagram panitia.'])
        @else
            <div class="flex max-w-3xl flex-col gap-5" data-tab-grup>
                @if ($pakaiTab)
                    <div class="grid grid-cols-2 gap-3" role="tablist" aria-label="Pilih hari" data-tab-daftar hidden>
                        @foreach ($perHari as $tanggal => $daftar)
                            @php $t = $tanggal ? \Illuminate\Support\Carbon::parse($tanggal) : null; @endphp
                            <button type="button" role="tab" id="tab-hari-{{ $loop->iteration }}" aria-controls="panel-hari-{{ $loop->iteration }}"
                                    aria-selected="{{ $tanggal === $pilihan ? 'true' : 'false' }}" tabindex="{{ $tanggal === $pilihan ? '0' : '-1' }}"
                                    class="tab-hari flex flex-col items-start gap-0.5 rounded-2xl border-2 border-tinta bg-white px-4 py-3 text-left shadow-pop-sm transition-colors">
                                <span class="text-xs font-extrabold tracking-[0.14em] uppercase">Hari {{ $loop->iteration }}</span>
                                <span class="font-display text-xl leading-tight font-bold sm:text-2xl">{{ $t ? $t->translatedFormat('l, j M') : 'Tanggal menyusul' }}</span>
                                <span class="text-[13px] font-semibold">{{ $daftar->count() }} acara · {{ str_replace(':', '.', substr((string) $daftar->first()->waktu_mulai, 0, 5)) }}–{{ str_replace(':', '.', substr((string) ($daftar->last()->waktu_selesai ?? $daftar->last()->waktu_mulai), 0, 5)) }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif

                @foreach ($perHari as $tanggal => $daftar)
                    @php $t = $tanggal ? \Illuminate\Support\Carbon::parse($tanggal) : null; @endphp
                    <div @if ($pakaiTab) role="tabpanel" id="panel-hari-{{ $loop->iteration }}" aria-labelledby="tab-hari-{{ $loop->iteration }}" data-tab-panel data-terpilih="{{ $tanggal === $pilihan ? 'true' : 'false' }}" tabindex="0" @endif
                         class="flex flex-col gap-3">
                        @if ($pakaiTab)
                            {{-- Judul hari hanya terlihat kalau tab tidak aktif (tanpa JavaScript). --}}
                            <h3 class="font-display text-2xl font-bold" data-tab-judul>Hari {{ $loop->iteration }} · {{ $t ? $t->translatedFormat('l, j F Y') : 'Tanggal menyusul' }}</h3>
                        @endif
                        <ol class="kartu-pop divide-y-2 divide-dashed divide-garis-tua overflow-hidden">
                            @foreach ($daftar as $item)
                                <li @class(['flex gap-3 px-4 py-3.5 sm:gap-5 sm:px-6', 'bg-rose-muda' => $item->acara_utama])>
                                    <span class="w-[5.6rem] shrink-0 pt-px font-display text-[15px] font-semibold text-zaitun tabular-nums sm:w-28 sm:text-base">{{ $jamItem($item) }}</span>
                                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                                        <h4 @class(['leading-snug', 'font-display text-lg font-bold' => $item->acara_utama, 'font-semibold' => ! $item->acara_utama])>
                                            {{ $item->judul }}
                                        </h4>
                                        @if ($item->acara_utama)
                                            <span class="inline-flex items-center gap-1 self-start rounded-full border-2 border-tinta bg-magenta-tua px-2.5 py-0.5 text-xs font-bold text-white">
                                                <x-hias jenis="bintang" class="size-3.5 text-oranye" /> Acara utama
                                            </span>
                                        @endif
                                        @if ($item->keterangan)
                                            <p class="text-[15px] leading-relaxed text-redup">{{ $item->keterangan }}</p>
                                        @endif
                                        @if ($item->lokasi || $item->kampus)
                                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-redup">
                                                @if ($item->lokasi)
                                                    <span class="inline-flex items-center gap-1"><x-ikon name="lokasi" class="size-4" /> {{ $item->lokasi }}</span>
                                                @endif
                                                @if ($item->kampus)
                                                    <a href="#kampus/{{ $item->kampus->slug }}" data-buka-dialog="dialog-kampus-{{ $item->kampus->id }}" class="inline-flex items-center gap-1 hover:underline"><x-ikon name="kampus" class="size-4" /> {{ $item->kampus->nama }}</a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
