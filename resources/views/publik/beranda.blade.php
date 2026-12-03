@extends('layouts.publik')

@php
    $p = \App\Models\Pengaturan::semua();
    $labelTanggal = \App\Models\Pengaturan::labelTanggal(true);
    $mulai = \App\Models\Pengaturan::tanggalMulai();
    $jamMulai = $p['jam_mulai'] ? str_replace(':', '.', $p['jam_mulai']).' WIB' : null;
    // Selama hari H (dua hari), hitung mundur diganti penanda "sedang berlangsung".
    $berlangsung = ! $acaraLewat && now()->greaterThanOrEqualTo($waktuAcara);
    $hariKe = $berlangsung ? min($jumlah['hari'], (int) $mulai->diffInDays(now()->startOfDay()) + 1) : null;
    // Untuk bagian Lokasi: "Rabu–Kamis, 13–14 Januari 2027" dan jam acara tiap hari.
    $tanggal = $labelTanggal;
    $jam = $p['jam_mulai'] ? str_replace(':', '.', $p['jam_mulai']).($p['jam_selesai'] ? '–'.str_replace(':', '.', $p['jam_selesai']) : '').' WIB' : null;
    $warnaHitung = [
        'hari' => 'bg-zaitun text-krem -rotate-2',
        'jam' => 'bg-magenta-tua text-white rotate-1',
        'menit' => 'bg-oranye text-tinta -rotate-1',
        'detik' => 'bg-rose text-tinta rotate-2',
    ];
@endphp

@section('isi')
    {{-- Satu halaman (one page). Urutan bagian sama dengan urutan menu di header. --}}

    {{-- Hero: logo di dalam "gerbang taman rahasia", tema CAMPUSCAPE, hitung mundur, dan lanskap bukit. --}}
    <section id="beranda" class="latar-titik relative isolate scroll-mt-20 overflow-hidden bg-krem" aria-labelledby="judul-beranda">
        <div aria-hidden="true" class="absolute -top-28 -right-28 -z-10 size-80 rounded-full bg-rose-muda sm:size-[30rem]"></div>
        <div aria-hidden="true" class="absolute top-[38%] -left-32 -z-10 size-64 rounded-full bg-oranye-muda sm:top-[30%]"></div>

        <div class="wadah grid items-center gap-8 pt-8 pb-32 sm:pt-12 sm:pb-40 lg:grid-cols-[1.08fr_0.92fr] lg:gap-10 lg:pt-14 lg:pb-48">
            {{-- Gerbang berisi logo resmi Campus Expo 2027 --}}
            <div class="animasi-masuk relative mx-auto w-[min(70vw,270px)] sm:w-[320px] lg:order-2 lg:w-[400px]" style="--urut: 0">
                <div aria-hidden="true" class="absolute inset-0 translate-x-3 -translate-y-3 rounded-t-full rounded-b-[36px] border-2 border-tinta bg-rose"></div>
                <div class="relative rounded-t-full rounded-b-[36px] border-2 border-tinta bg-white px-[12%] pt-[22%] pb-[9%] shadow-pop-lg">
                    <img src="{{ asset('images/brand/logo-campus-expo.webp') }}" alt="Logo Campus Expo 2027: Explore the Landscape of Your Future"
                         width="480" height="553" fetchpriority="high" decoding="async" class="h-auto w-full">
                </div>

                {{-- Hiasan: tiga bintang seperti di logo, bunga, daun, dan stiker angka --}}
                <div aria-hidden="true" class="absolute -top-3 -left-4 flex items-end gap-0.5 sm:-left-8">
                    <x-hias jenis="bintang" class="size-7 -rotate-12 text-oranye" />
                    <x-hias jenis="bintang" class="size-10 text-oranye" />
                    <x-hias jenis="bintang" class="size-7 rotate-12 text-oranye" />
                </div>
                <x-hias jenis="bunga" class="absolute -bottom-5 -left-6 size-14 text-rose sm:-left-9 sm:size-16" />
                <x-hias jenis="daun" class="absolute -right-4 -bottom-4 size-12 -rotate-12 text-zaitun-brand sm:-right-7 sm:size-14" />
                <span aria-hidden="true" class="absolute top-[30%] -right-7 rotate-6 rounded-full border-2 border-tinta bg-magenta-tua px-3 py-1 font-display text-sm font-semibold text-white shadow-pop-sm sm:-right-12 sm:text-base">
                    {{ $jumlah['kampus'] }} kampus
                </span>
                <span aria-hidden="true" class="absolute top-[58%] -left-8 -rotate-6 rounded-full border-2 border-tinta bg-zaitun px-3 py-1 font-display text-sm font-semibold text-krem shadow-pop-sm sm:-left-14 sm:text-base">
                    {{ $jumlah['anggota'] }} alumni
                </span>
            </div>

            <div class="flex flex-col items-start gap-5 lg:order-1">
                <a href="#jadwal" class="animasi-masuk inline-flex items-center gap-2 rounded-full border-2 border-tinta bg-white px-3.5 py-1.5 text-sm font-bold shadow-pop-sm transition-colors hover:bg-oranye-muda" style="--urut: 1">
                    <x-ikon name="kalender" class="size-4 text-magenta-tua" /> {{ $labelTanggal }}
                </a>

                <h1 id="judul-beranda" class="animasi-masuk flex flex-col gap-1 font-display" style="--urut: 2">
                    <span class="text-sm font-semibold tracking-[0.18em] text-zaitun uppercase sm:text-base">Campus Expo 2027 · SMAN 1 Kandanghaur</span>
                    <span class="judul-hero text-[54px] leading-[0.95] font-bold text-magenta sm:text-[84px] lg:text-[92px]">Campuscape</span>
                    <span class="mt-2 text-[27px] leading-[1.2] font-semibold text-balance text-tinta sm:text-4xl">
                        Explore the <span class="inline-block -rotate-2 rounded-xl border-2 border-tinta bg-oranye px-2 leading-tight">Landscape</span>
                        of Your <span class="relative inline-block">Future<x-hias jenis="coret" class="absolute -bottom-2.5 left-0 h-3 w-full text-magenta" /></span>
                    </span>
                </h1>

                <p class="animasi-masuk max-w-xl text-base leading-relaxed text-redup sm:text-lg" style="--urut: 3">{{ $p['deskripsi'] }}</p>

                @if ($berlangsung)
                    <a href="#jadwal" class="animasi-masuk flex w-full max-w-md items-center gap-3 rounded-3xl border-2 border-tinta bg-zaitun p-4 text-krem shadow-pop transition-colors hover:bg-zaitun-gelap" style="--urut: 4">
                        <span aria-hidden="true" class="relative flex size-3.5 shrink-0">
                            <span class="denyut absolute inset-0 rounded-full bg-oranye"></span>
                            <span class="relative size-3.5 rounded-full border-2 border-tinta bg-oranye"></span>
                        </span>
                        <span class="flex min-w-0 flex-col">
                            <span class="font-display text-xl leading-tight font-bold">Campus Expo sedang berlangsung!</span>
                            <span class="text-sm font-bold text-zaitun-muda">@if ($jumlah['hari'] > 1)Hari ke-{{ $hariKe }} dari {{ $jumlah['hari'] }} · @endif Lihat rundown hari ini</span>
                        </span>
                        <x-ikon name="panah" class="ml-auto size-5 shrink-0" />
                    </a>
                @elseif (! $acaraLewat)
                    <div class="animasi-masuk flex w-full max-w-md flex-col gap-2" style="--urut: 4">
                        <p class="text-sm font-bold text-zaitun">Hitung mundur ke {{ $mulai->translatedFormat('l, j F') }}@if ($jamMulai) · {{ $jamMulai }}@endif</p>
                        <div class="grid grid-cols-4 gap-2.5 sm:gap-3" data-countdown="{{ $waktuAcara->toIso8601String() }}" data-reload-when-done
                             role="timer" aria-label="Hitung mundur menuju Campus Expo 2027">
                            @php $s = max(0, $waktuAcara->getTimestamp() - now()->getTimestamp()); @endphp
                            @foreach (['hari' => intdiv($s, 86400), 'jam' => intdiv($s % 86400, 3600), 'menit' => intdiv($s % 3600, 60), 'detik' => $s % 60] as $unit => $nilai)
                                <div class="flex flex-col items-center rounded-2xl border-2 border-tinta py-2 shadow-pop-sm {{ $warnaHitung[$unit] }}">
                                    <span class="font-display text-[30px] leading-tight font-bold tabular-nums sm:text-4xl" data-unit="{{ $unit }}">{{ $unit === 'hari' ? $nilai : str_pad((string) $nilai, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-xs font-bold">{{ ucfirst($unit) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif ($dokumentasi->isNotEmpty())
                    {{-- Setelah acara lewat, hitung mundur diganti foto dokumentasi dari Galeri. --}}
                    <div class="animasi-masuk flex w-full max-w-xl flex-col gap-2" style="--urut: 4">
                        <span class="text-sm font-bold text-zaitun">Dokumentasi Campus Expo 2027</span>
                        <div class="grid grid-cols-3 gap-2.5">
                            @foreach ($dokumentasi->take(3) as $foto)
                                <img src="{{ $foto->thumb_url }}" alt="{{ $foto->keterangan ?: 'Dokumentasi acara' }}" loading="lazy" class="aspect-[4/3] w-full rounded-2xl border-2 border-tinta object-cover">
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="animasi-masuk flex flex-wrap gap-3 pt-1" style="--urut: 5">
                    <a href="#kampus" class="tombol-magenta">Jelajahi kampus <x-ikon name="panah" class="size-[18px]" /></a>
                    <a href="#fotobooth/mulai" data-buka-dialog="dialog-fotobooth" class="tombol-oranye"><x-ikon name="kamera" class="size-[18px]" /> Fotobooth</a>
                </div>
            </div>
        </div>

        {{-- Lanskap bukit: "landscape of your future" --}}
        <div aria-hidden="true" class="absolute inset-x-0 bottom-0 -z-10 h-28 sm:h-40">
            <svg class="absolute inset-0 size-full" viewBox="0 0 1440 160" preserveAspectRatio="none" focusable="false">
                <path d="M0 70C200 30 380 28 600 62s440 70 840 4v94H0z" fill="#D4D6A4" stroke="#1F2410" stroke-width="2" vector-effect="non-scaling-stroke" />
                <path d="M0 112c260-44 520 16 780-12s420-50 660-14v74H0z" fill="#878344" stroke="#1F2410" stroke-width="2" vector-effect="non-scaling-stroke" />
                <path d="M0 140c330-22 640 18 960-4s380-16 480-6v30H0z" fill="#4B5425" stroke="#1F2410" stroke-width="2" vector-effect="non-scaling-stroke" />
                <path d="M640 160c10-24 40-36 90-44s96-18 120-34" fill="none" stroke="#FFF8EC" stroke-width="10" stroke-linecap="round" vector-effect="non-scaling-stroke" />
            </svg>
            <x-hias jenis="bunga" class="absolute bottom-[38%] left-[7%] size-7 text-rose sm:size-9" />
            <x-hias jenis="bunga" class="absolute bottom-[52%] left-[34%] hidden size-7 text-white sm:block" />
            <x-hias jenis="bunga" class="absolute right-[9%] bottom-[30%] size-8 text-magenta sm:size-10" />
            <x-hias jenis="daun" class="absolute right-[28%] bottom-[44%] size-6 text-zaitun-muda sm:size-8" />
        </div>
    </section>

    {{-- Pita segmen acara (hiasan, isinya dijelaskan lengkap di bagian Konsep) --}}
    <div aria-hidden="true" class="overflow-hidden border-b-2 border-tinta bg-zaitun py-3">
        <div class="flex w-max items-center gap-5 pl-4 font-display text-lg font-semibold tracking-wide whitespace-nowrap text-krem uppercase sm:text-xl">
            @foreach (range(1, 2) as $ulang)
                @foreach (['Future Horizon Talkshow', 'Campscape Booth', 'Parade Kampus', 'Seeds of Hope', 'Campscape Talks', 'Fotobooth'] as $teks)
                    <span>{{ $teks }}</span><x-hias jenis="bintang" class="size-5 text-oranye" />
                @endforeach
            @endforeach
        </div>
    </div>

    @include('publik.bagian.pengumuman')
    @include('publik.bagian.konsep')
    @include('publik.bagian.jadwal')
    @include('publik.bagian.kampus')
    @include('publik.bagian.panitia')
    @include('publik.bagian.fotobooth')
    @include('publik.bagian.galeri')
    @include('publik.bagian.faq')
    @include('publik.bagian.pesan')
    @include('publik.bagian.sosmed')
    @include('publik.bagian.lokasi')
@endsection
