{{-- Fotobooth: ajakan di beranda + jendela fotobooth (kamera/galeri → bingkai → simpan 9:16 untuk Instagram Story).
     Skrip fotobooth baru dimuat saat jendelanya dibuka (resources/js/fotobooth.js). --}}
@php
    $akunIg = $p['instagram'] ? '@'.$p['instagram'] : '';
    $bingkai = [
        'taman' => ['Secret Garden', 'Satu foto dalam gerbang taman', 'bg-zaitun', 'bg-rose'],
        'strip' => ['Photo Strip', 'Tiga foto berurutan', 'bg-rose-muda', 'bg-white'],
        'pass' => ['Future Pass', 'Tiket dengan nama & kampus impian', 'bg-oranye', 'bg-krem'],
    ];
@endphp
<x-gelombang warna="text-zaitun" latar="bg-rose-muda" />
<section id="fotobooth" class="relative isolate scroll-mt-20 overflow-hidden bg-zaitun py-14 text-krem sm:py-20" aria-labelledby="judul-fotobooth">
    <div aria-hidden="true" class="absolute -right-24 -bottom-24 -z-10 size-72 rounded-full border-2 border-tinta bg-zaitun-brand sm:size-96"></div>
    <x-hias jenis="kilau" class="absolute bottom-10 left-[6%] size-10 text-oranye" />

    <div class="wadah grid items-center gap-10 lg:grid-cols-[1fr_1fr]">
        <div class="flex flex-col gap-5">
            @include('partials.kepala-bagian', [
                'id' => 'judul-fotobooth', 'label' => 'Fotobooth', 'warnaLabel' => 'bg-rose', 'gelap' => true,
                'judulHtml' => 'Abadikan momenmu di <span class="text-rose">Campuscape</span>',
                'pengantar' => 'Pilih bingkai, ambil foto, lalu simpan dalam ukuran 9:16 yang pas untuk Instagram Story.'.($akunIg ? ' Jangan lupa tag '.$akunIg.'!' : ''),
            ])

            <ol class="flex flex-col gap-3" data-reveal>
                @foreach (['Pilih bingkai favoritmu', 'Foto pakai kamera atau pilih dari galeri', 'Simpan, lalu posting ke Instagram Story'] as $langkah)
                    <li class="flex items-center gap-3 text-base font-bold sm:text-[17px]">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-oranye font-display text-lg text-tinta">{{ $loop->iteration }}</span>
                        {{ $langkah }}
                    </li>
                @endforeach
            </ol>

            <div class="flex flex-col items-start gap-3" data-reveal>
                <a href="#fotobooth/mulai" data-buka-dialog="dialog-fotobooth" class="tombol-oranye"><x-ikon name="kamera" class="size-5" /> Buka fotobooth</a>
                <p class="flex items-center gap-2 text-sm text-krem/90"><x-ikon name="kunci" class="size-4 shrink-0" /> Foto diproses di HP-mu sendiri, tidak diunggah ke server.</p>
                <noscript><p class="text-sm font-bold text-rose">Fotobooth butuh JavaScript. Aktifkan JavaScript di browser untuk memakainya.</p></noscript>
            </div>
        </div>

        {{-- Contoh tiga bingkai (gambar asli hasil fotobooth sebelum diberi foto). --}}
        <div class="relative mx-auto flex w-full max-w-md items-end justify-center gap-3 sm:gap-4" aria-hidden="true">
            @foreach (array_keys($bingkai) as $i => $kunci)
                <img src="{{ asset('images/brand/fotobooth-'.$kunci.'.webp') }}" alt="" width="360" height="640" loading="lazy" decoding="async"
                     @class([
                         'w-[31%] rounded-2xl border-2 border-tinta bg-krem shadow-pop',
                         '-rotate-6 translate-y-3' => $i === 0,
                         'z-10 w-[36%] -translate-y-2' => $i === 1,
                         'rotate-6 translate-y-3' => $i === 2,
                     ])>
            @endforeach
        </div>
    </div>
</section>

@push('dialog')
    <dialog id="dialog-fotobooth" class="dialog dialog-fotobooth" data-hash="fotobooth/mulai" aria-labelledby="judul-dialog-fotobooth" data-fotobooth
            data-logo="{{ asset('images/brand/logo-campus-expo.png') }}" data-tanggal="{{ \App\Models\Pengaturan::labelTanggal() }}"
            data-lokasi="{{ $p['lokasi'] }}" data-akun="{{ $akunIg }}">
        <div class="flex items-center justify-between gap-3 border-b-2 border-tinta bg-oranye px-4 py-2.5 sm:px-5">
            <h2 id="judul-dialog-fotobooth" class="flex items-center gap-2 font-display text-xl font-bold"><x-ikon name="kamera" /> Fotobooth Campuscape</h2>
            <button type="button" class="flex size-11 items-center justify-center rounded-full border-2 border-tinta bg-white" data-tutup-dialog aria-label="Tutup fotobooth">
                <x-ikon name="x" />
            </button>
        </div>

        <div class="fb-isi">
            <div class="fb-panggung" data-fb-panggung>
                <canvas width="540" height="960" class="fb-kanvas" data-fb-kanvas role="img" aria-label="Pratinjau foto dengan bingkai Campus Expo 2027, ukuran 9:16"></canvas>
                <div class="fb-hitung" data-fb-hitung aria-live="assertive" hidden></div>
                <div class="fb-kilat" data-fb-kilat aria-hidden="true"></div>
            </div>

            <div class="fb-kontrol">
                <fieldset class="flex flex-col gap-2">
                    <legend class="mb-2 font-display text-lg font-bold">Pilih bingkai</legend>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($bingkai as $kunci => [$nama, $ket, $warna, $warnaDalam])
                            <label class="fb-pilihan">
                                <input type="radio" name="fb-bingkai" value="{{ $kunci }}" class="sr-only" data-fb-bingkai @checked($loop->first)>
                                <span class="fb-pilihan-kotak">
                                    <span aria-hidden="true" class="flex aspect-[9/16] w-7 shrink-0 items-center justify-center rounded-md border-2 border-tinta {{ $warna }}">
                                        <span class="h-1/2 w-3/5 rounded-t-full border-2 border-tinta {{ $warnaDalam }}"></span>
                                    </span>
                                    <span class="flex min-w-0 flex-col text-left">
                                        <span class="text-sm leading-tight font-extrabold">{{ $nama }}</span>
                                        <span class="hidden text-xs leading-snug text-redup sm:block">{{ $ket }}</span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="grid gap-3 sm:grid-cols-2" data-fb-teks hidden>
                    <div>
                        <label for="fb-nama" class="label">Nama kamu</label>
                        <input id="fb-nama" type="text" class="input-pop" maxlength="40" autocomplete="given-name" placeholder="Contoh: Nayla" data-fb-nama>
                    </div>
                    <div>
                        <label for="fb-kampus" class="label">Kampus impian</label>
                        <input id="fb-kampus" type="text" class="input-pop" maxlength="60" list="fb-daftar-kampus" placeholder="Ketik atau pilih" data-fb-kampus>
                        <datalist id="fb-daftar-kampus">
                            @foreach ($kampus->sortBy('nama') as $k)
                                <option value="{{ $k->nama }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>

                <p class="rounded-2xl border-2 border-tinta bg-oranye-muda px-3 py-2 text-sm font-bold" role="status" data-fb-pesan hidden></p>

                <input type="file" accept="image/*" multiple hidden data-fb-file aria-label="Pilih foto dari galeri">

                <div class="flex gap-3" data-fb-aksi="awal">
                    <button type="button" class="tombol-magenta flex-1" data-fb-kamera><x-ikon name="kamera" class="size-5" /> <span><span class="hidden sm:inline">Buka </span>Kamera</span></button>
                    <button type="button" class="tombol-putih flex-1" data-fb-galeri><x-ikon name="galeri" class="size-5" /> <span><span class="hidden sm:inline">Pilih dari </span>Galeri</span></button>
                </div>

                <div class="flex items-center justify-between gap-3" data-fb-aksi="kamera" hidden>
                    <button type="button" class="tombol-putih px-4" data-fb-batal>Batal</button>
                    <button type="button" class="fb-jepret" data-fb-jepret aria-label="Ambil foto (hitung mundur 3 detik)"><span></span></button>
                    <button type="button" class="tombol-putih px-4" data-fb-balik aria-label="Ganti kamera depan atau belakang"><x-ikon name="balik" class="size-5" /></button>
                </div>

                <div class="flex gap-3 sm:flex-wrap" data-fb-aksi="hasil" hidden>
                    <button type="button" class="tombol-magenta flex-1 px-4" data-fb-simpan><x-ikon name="unduh" class="size-5" /> <span>Simpan<span class="hidden sm:inline"> foto</span></span></button>
                    <button type="button" class="tombol-oranye flex-1 px-4" data-fb-bagikan hidden><x-ikon name="instagram" class="size-5" /> Bagikan</button>
                    <button type="button" class="tombol-putih shrink-0 px-3.5 sm:flex-1 sm:px-5" data-fb-ulangi aria-label="Ulangi, ambil foto lagi"><x-ikon name="ulang" class="size-5" /> <span class="hidden sm:inline">Ulangi</span></button>
                </div>

                <p class="text-[13px] leading-relaxed text-redup">Hasilnya 1080 × 1920 piksel (9:16). Foto diproses di HP-mu sendiri dan tidak diunggah ke server.</p>
            </div>
        </div>
    </dialog>
@endpush
