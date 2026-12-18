{{-- Pesan anonim seperti NGL: pengunjung menulis pertanyaan/saran/pesan tanpa nama, masuk ke admin → Pesan anonim.
     Tanpa JavaScript formulir tetap terkirim biasa (halaman dimuat ulang ke #pesan). --}}
@php
    $terbuka = \App\Models\PesanAnonim::terbuka();
    $terkirim = session('pesan_terkirim');
    $akun = $p['instagram'] ? '@'.$p['instagram'] : 'Panitia Campus Expo';
    // Ide pesan untuk tombol dadu (diambil acak).
    $ide = [
        'Kak, jurusan apa yang prospek kerjanya bagus tapi jarang dilirik?',
        'Ikut SNBT tanpa les bisa lolos nggak sih?',
        'Kuliah sambil kerja itu capek nggak, kak?',
        'Ada beasiswa buat anak daerah kayak kita?',
        'Aku bingung pilih jurusan sesuai minat atau sesuai peluang kerja',
        'Gimana rasanya kuliah jauh dari rumah?',
        'Kampus mana yang organisasinya paling seru?',
        'Bocorin dong doorprize-nya apa aja',
        'Pesan buat panitia: semangat terus, acaranya pasti keren!',
        'Kak, biaya hidup jadi anak kos per bulan kira-kira berapa?',
        'Lebih baik kampus favorit atau jurusan favorit?',
        'Takut nggak lolos SNBP, harus siapin apa dari sekarang?',
    ];
@endphp
<section id="pesan" class="relative scroll-mt-20 pb-16 sm:pb-24" aria-labelledby="judul-pesan">
    <div class="wadah grid items-center gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">
        <div class="flex flex-col gap-5">
            @include('partials.kepala-bagian', [
                'id' => 'judul-pesan', 'label' => 'Pesan anonim', 'warnaLabel' => 'bg-oranye',
                'judulHtml' => 'Malu nanya? Kirim <span class="text-magenta-tua">anonim</span> aja',
                'pengantar' => 'Tanya soal jurusan, kampus, beasiswa, atau titip pesan buat panitia tanpa perlu menyebut nama. Semua pesan dibaca panitia, dan pertanyaan yang seru bakal dijawab di Instagram Story '.$akun.'.',
            ])
            <ul class="flex flex-col gap-2.5 text-[15px] font-bold" data-reveal>
                @foreach ([['kunci', 'Tanpa nama, tanpa akun, tanpa login'], ['obrolan', 'Pertanyaan, saran, kritik, atau sekadar semangat'], ['instagram', 'Jawabannya muncul di Story Instagram panitia']] as [$ikon, $teks])
                    <li class="flex items-center gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-rose"><x-ikon :name="$ikon" class="size-[18px]" /></span>
                        {{ $teks }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="relative mx-auto w-full max-w-md" data-reveal>
            <x-hias jenis="bintang" class="absolute -top-5 -left-4 z-10 size-10 -rotate-12 text-oranye" />
            <x-hias jenis="kilau" class="absolute -right-3 -bottom-4 z-10 size-9 text-magenta" />

            <div class="kartu-pop overflow-hidden shadow-pop-lg" data-pesan>
                <div class="flex items-center gap-3 border-b-2 border-tinta bg-magenta px-4 py-3.5 text-white">
                    <span class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-tinta bg-krem p-1">
                        <img src="{{ asset('images/brand/logo-mark.webp') }}" alt="" width="160" height="156" loading="lazy" class="h-auto w-full">
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[13px] font-bold text-rose-muda">{{ $akun }}</p>
                        <p class="font-display text-xl leading-tight font-bold">kirimi kami pesan anonim!</p>
                    </div>
                </div>

                @if (! $terbuka)
                    <div class="latar-titik flex flex-col items-center gap-3 bg-rose-muda px-5 py-8 text-center">
                        <span class="flex size-14 items-center justify-center rounded-full border-2 border-tinta bg-white"><x-ikon name="kunci" class="size-6" /></span>
                        <p class="font-display text-xl font-bold">Kotak pesan sedang ditutup</p>
                        <p class="text-[15px] text-redup">Panitia sedang istirahat membaca pesan. Coba lagi nanti, atau sapa kami di Instagram {{ $akun }}.</p>
                    </div>
                @else
                    <form method="post" action="{{ route('pesan.kirim') }}" class="latar-titik flex flex-col gap-3 bg-rose-muda p-4 sm:p-5" data-pesan-form @if ($terkirim) hidden @endif>
                        @csrf
                        <label for="pesan-isi" class="sr-only">Pesan anonim untuk panitia</label>
                        <div class="relative">
                            <textarea id="pesan-isi" name="isi" rows="5" maxlength="{{ \App\Models\PesanAnonim::MAKS_HURUF }}" required
                                      placeholder="Tulis pertanyaan, saran, atau pesan buat panitia di sini…"
                                      class="block w-full resize-none rounded-2xl border-2 border-tinta bg-white px-4 pt-3.5 pb-14 text-[17px] leading-relaxed font-semibold text-tinta shadow-pop-sm placeholder:font-normal placeholder:text-redup"
                                      data-pesan-isi @error('isi') aria-invalid="true" aria-describedby="pesan-galat" @enderror>{{ old('isi') }}</textarea>
                            <span class="pointer-events-none absolute right-4 bottom-3.5 text-xs font-bold text-redup" data-pesan-hitung aria-hidden="true">0/{{ \App\Models\PesanAnonim::MAKS_HURUF }}</span>
                            <button type="button" class="absolute bottom-2.5 left-2.5 inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-tinta bg-oranye px-3.5 text-sm font-extrabold shadow-pop-sm transition-[translate,box-shadow] duration-150 hover:-translate-y-0.5 active:translate-y-0 active:shadow-none"
                                    data-pesan-dadu data-ide='@json($ide)' hidden>
                                <x-ikon name="dadu" class="size-5" /> Ide acak
                            </button>
                        </div>

                        {{-- Jebakan bot: tidak terlihat dan tidak bisa difokus oleh manusia. --}}
                        <div class="absolute -left-[9999px] size-px overflow-hidden" aria-hidden="true">
                            <label for="pesan-situs">Situs web (kosongkan)</label>
                            <input id="pesan-situs" type="text" name="situs" tabindex="-1" autocomplete="off">
                        </div>

                        <p id="pesan-galat" class="rounded-2xl border-2 border-tinta bg-white px-3 py-2 text-sm font-bold text-magenta-tua" role="alert" data-pesan-galat @error('isi') @else hidden @enderror>@error('isi'){{ $message }}@enderror</p>

                        <button type="submit" class="tombol-magenta w-full" data-pesan-kirim><x-ikon name="kirim" class="size-5" /> Kirim pesan</button>
                        <p class="flex items-start gap-2 text-[13px] leading-snug text-redup">
                            <x-ikon name="kunci" class="mt-0.5 size-4 shrink-0" />
                            <span>Anonim: pesan disimpan tanpa nama, akun, atau alamat IP-mu, jadi panitia tidak tahu siapa pengirimnya. Pesan yang kasar atau menyinggung SARA akan dihapus.</span>
                        </p>
                    </form>

                    <div class="latar-titik flex flex-col items-center gap-3 bg-rose-muda px-5 py-8 text-center" data-pesan-berhasil role="status" @unless ($terkirim) hidden @endunless>
                        <span class="pesan-amplop flex size-16 items-center justify-center rounded-full border-2 border-tinta bg-oranye shadow-pop"><x-ikon name="kirim" class="size-7" /></span>
                        <p class="font-display text-2xl font-bold">Terkirim!</p>
                        <p class="text-[15px] text-redup">Pesanmu sudah masuk ke kotak panitia tanpa nama. Pantau Instagram Story {{ $akun }}, siapa tahu dijawab!</p>
                        <a href="#pesan" class="tombol-putih mt-1" data-pesan-lagi><x-ikon name="ulang" class="size-5" /> Kirim pesan lagi</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
