{{-- Fotobooth: ajakan di beranda + jendela fotobooth (kamera/galeri → bingkai → simpan 9:16 untuk Instagram Story).
     Skrip fotobooth baru dimuat saat jendelanya dibuka (resources/js/fotobooth.js). --}}
@php
    $akunIg = $p['instagram'] ? '@'.$p['instagram'] : '';
    // Urutan dan nama harus sama dengan resources/js/fotobooth/bingkai.js. Gambar contoh: public/images/brand/fotobooth-{kunci}.webp
    $bingkai = [
        'taman' => ['Secret Garden', 'sendiri'],
        'majalah' => ['Cover Majalah', 'sendiri'],
        'pass' => ['Future Pass', 'sendiri'],
        'wisuda' => ['Future Graduate', 'sendiri'],
        'harapan' => ['Seeds of Hope', 'sendiri'],
        'strip' => ['Photo Strip', 'ramean'],
        'kolase' => ['Kolase 4 Pose', 'ramean'],
        'squad' => ['Squad Goals', 'ramean'],
        'film' => ['Poster Film', 'ramean'],
    ];
    $jumlah = collect($bingkai)->countBy(fn ($b) => $b[1]);
    $contoh = ['wisuda', 'majalah', 'kolase', 'film', 'harapan'];
@endphp
<x-gelombang warna="text-zaitun" latar="bg-rose-muda" />
<section id="fotobooth" class="relative isolate scroll-mt-20 overflow-hidden bg-zaitun py-14 text-krem sm:py-20" aria-labelledby="judul-fotobooth">
    <div aria-hidden="true" class="absolute -right-24 -bottom-24 -z-10 size-72 rounded-full border-2 border-tinta bg-zaitun-brand sm:size-96"></div>
    <x-hias jenis="kilau" class="absolute bottom-10 left-[6%] hidden size-10 text-oranye sm:block" />

    <div class="wadah grid items-center gap-10 lg:grid-cols-[1fr_1fr]">
        <div class="flex flex-col gap-5">
            @include('partials.kepala-bagian', [
                'id' => 'judul-fotobooth', 'label' => 'Fotobooth', 'warnaLabel' => 'bg-rose', 'gelap' => true,
                'judulHtml' => 'Abadikan momenmu di <span class="text-rose">Campuscape</span>',
                'pengantar' => count($bingkai).' bingkai seru: jadi cover majalah, calon wisudawan, sampai poster film bareng geng. Hasilnya 9:16, pas untuk Instagram Story.'.($akunIg ? ' Jangan lupa tag '.$akunIg.'!' : ''),
            ])

            <div class="flex flex-wrap gap-2" data-reveal>
                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-tinta bg-rose px-3 py-1 text-sm font-extrabold text-tinta"><x-ikon name="pribadi" class="size-4" /> {{ $jumlah['sendiri'] }} bingkai sendiri</span>
                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-tinta bg-oranye px-3 py-1 text-sm font-extrabold text-tinta"><x-ikon name="orang" class="size-4" /> {{ $jumlah['ramean'] }} bingkai ramean</span>
            </div>

            <ol class="flex flex-col gap-3" data-reveal>
                @foreach (['Pilih bingkai sendiri atau ramean', 'Foto pakai kamera (ada aba-aba pose!) atau dari galeri', 'Simpan, lalu posting ke Instagram Story'] as $langkah)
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

        {{-- Kipas contoh bingkai (hasil fotobooth asli dengan foto ilustrasi). --}}
        <div class="mx-auto flex w-full max-w-lg items-center justify-center py-4" aria-hidden="true">
            @foreach ($contoh as $i => $kunci)
                <img src="{{ asset('images/brand/fotobooth-'.$kunci.'.webp') }}" alt="" width="270" height="480" loading="lazy" decoding="async"
                     @class([
                         'relative -mx-[2.5%] rounded-xl border-2 border-tinta bg-krem shadow-pop sm:rounded-2xl',
                         'w-[22%] -rotate-12 translate-y-6' => $i === 0,
                         'z-10 w-[25%] -rotate-6 translate-y-2' => $i === 1,
                         'z-20 w-[29%]' => $i === 2,
                         'z-10 w-[25%] rotate-6 translate-y-2' => $i === 3,
                         'w-[22%] rotate-12 translate-y-6' => $i === 4,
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
                <div class="fb-pose" data-fb-pose aria-live="polite" hidden></div>
            </div>

            <div class="fb-kontrol">
                <fieldset class="flex min-w-0 flex-col gap-3">
                    <legend class="mb-2 font-display text-lg font-bold">Pilih bingkai</legend>
                    <div class="grid grid-cols-2 gap-1 rounded-full border-2 border-tinta bg-white p-1" role="radiogroup" aria-label="Jenis bingkai">
                        @foreach (['sendiri' => ['Sendiri', 'pribadi'], 'ramean' => ['Ramean', 'orang']] as $kategori => [$label, $ikon])
                            <label class="fb-kategori">
                                <input type="radio" name="fb-kategori" value="{{ $kategori }}" class="sr-only" data-fb-kategori @checked($loop->first)>
                                <span><x-ikon :name="$ikon" class="size-[18px]" /> {{ $label }} <span class="fb-kategori-jumlah">{{ $jumlah[$kategori] }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    <div class="fb-daftar-bingkai" role="radiogroup" aria-label="Bingkai">
                        @foreach ($bingkai as $kunci => [$nama, $kategori])
                            <label class="fb-pilihan" data-fb-pilihan data-kategori="{{ $kategori }}" @if ($kategori !== 'sendiri') hidden @endif>
                                <input type="radio" name="fb-bingkai" value="{{ $kunci }}" class="sr-only" data-fb-bingkai @checked($loop->first)>
                                <span class="fb-pilihan-kotak">
                                    <img src="{{ asset('images/brand/fotobooth-'.$kunci.'.webp') }}" alt="" width="270" height="480" loading="lazy" decoding="async" class="fb-pilihan-gambar">
                                    <span class="fb-pilihan-nama">{{ $nama }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="grid gap-3 sm:grid-cols-2" data-fb-teks hidden>
                    <div data-fb-isian="nama" hidden>
                        <label for="fb-nama" class="label">Nama kamu</label>
                        <input id="fb-nama" type="text" class="input-pop" maxlength="40" autocomplete="given-name" placeholder="Contoh: Nayla" data-fb-input="nama">
                    </div>
                    <div data-fb-isian="kampus" hidden>
                        <label for="fb-kampus" class="label">Kampus impian</label>
                        <input id="fb-kampus" type="text" class="input-pop" maxlength="60" list="fb-daftar-kampus" placeholder="Ketik atau pilih" data-fb-input="kampus">
                        <datalist id="fb-daftar-kampus">
                            @foreach ($kampus->sortBy('nama') as $k)
                                <option value="{{ $k->nama }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div data-fb-isian="jurusan" hidden>
                        <label for="fb-jurusan" class="label">Jurusan impian</label>
                        <input id="fb-jurusan" type="text" class="input-pop" maxlength="50" placeholder="Contoh: Kedokteran" data-fb-input="jurusan">
                    </div>
                    <div class="sm:col-span-2" data-fb-isian="harapan" hidden>
                        <label for="fb-harapan" class="label">Harapanmu untuk masa depan</label>
                        <textarea id="fb-harapan" class="input-pop py-2.5" rows="2" maxlength="90" placeholder="Contoh: Lolos SNBP di kampus impian dan bikin orang tua bangga" data-fb-input="harapan"></textarea>
                    </div>
                    <div class="sm:col-span-2" data-fb-isian="geng" hidden>
                        <label for="fb-geng" class="label">Nama geng atau kelas</label>
                        <input id="fb-geng" type="text" class="input-pop" maxlength="40" placeholder="Contoh: XII IPA 2" data-fb-input="geng">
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
