{{-- Konsep acara dari dokumen "KONSEP ACARA": tema CAMPUSCAPE, konsep Secret Garden, lima segmen, dan tujuan. --}}
@php
    $segmen = [
        ['sekolah', 'Roadshow', 'Campscape Goes to Class', 'Panitia datang ke kelas-kelas untuk mengenalkan Campus Expo 2027 ke siswa/i SMAN 1 Kandanghaur.', 'bg-rose-muda', 'lg:col-span-2'],
        ['mik', 'Talkshow', 'Future Horizon', 'Talkshow inspiratif bersama para alumni SMAN 1 Kandanghaur.', 'bg-oranye-muda', 'lg:col-span-2'],
        ['booth', 'Booth', 'Campscape Booth', 'Booth kampus yang interaktif: ikut games, menangkan hadiah, sekalian kenalan dengan kampusnya.', 'bg-zaitun text-krem', 'lg:col-span-2'],
        ['benih', 'Wishes board', 'Seeds of Hope', 'Tulis harapanmu untuk masa depan di banner dekat lapangan belakang. Siapkan mimpi terbaikmu!', 'bg-white', 'lg:col-span-3'],
        ['obrolan', 'Sharing session', 'Campscape Talks', 'Ngobrol bareng alumni SMAN 1 Kandanghaur yang menginspirasi, biar kamu makin termotivasi.', 'bg-magenta-tua text-white', 'sm:col-span-2 lg:col-span-3'],
    ];
    $tujuan = [
        'Gambaran nyata kehidupan kampus',
        'Kenal banyak jurusan, organisasi, dan peluang',
        'Mengenali minat dan potensi diri',
        'Pengalaman yang seru dan interaktif',
        'Lebih percaya diri menentukan masa depan',
    ];
    $angka = [
        ['kampus', 'kampus hadir', 'bg-white', '-rotate-2'],
        ['anggota', 'alumni panitia', 'bg-rose', 'rotate-1'],
        ['divisi', 'divisi', 'bg-oranye', 'rotate-2'],
        ['hari', 'hari acara', 'bg-zaitun-muda', '-rotate-1'],
    ];
@endphp
<x-gelombang warna="text-zaitun-muda" latar="bg-krem" />
<section id="konsep" class="relative scroll-mt-20 overflow-hidden bg-zaitun-muda py-14 sm:py-20" aria-labelledby="judul-konsep">
    <x-hias jenis="kilau" class="absolute top-10 right-[6%] size-8 text-white sm:size-10" />
    <x-hias jenis="bunga" class="absolute right-[6%] bottom-10 hidden size-16 text-rose sm:block" />

    <div class="wadah flex flex-col gap-10">
        @include('partials.kepala-bagian', [
            'id' => 'judul-konsep', 'label' => 'Konsep acara',
            'judulHtml' => 'Selamat datang di <span class="text-magenta-tua">Campuscape</span>',
            'pengantar' => 'Dunia kampus itu seperti lanskap yang luas: penuh pilihan jurusan, lingkungan, organisasi, pengalaman, dan peluang. Setiap orang punya perjalanan dan tujuan yang berbeda. Di sini kamu bisa menjelajahi kemungkinan-kemungkinan itu, menemukan jalanmu sendiri, dan mulai membayangkan masa depan yang ingin kamu bangun.',
        ])

        <div class="grid gap-5 lg:grid-cols-[1.15fr_1fr] lg:items-stretch">
            {{-- Secret Garden --}}
            <article class="kartu-pop relative flex flex-col gap-3 overflow-hidden bg-zaitun p-6 pb-24 text-krem sm:p-8 sm:pb-24" data-reveal>
                {{-- Hiasan di area bawah kartu (pb-24) supaya tidak menimpa teks. --}}
                <div aria-hidden="true" class="absolute -right-8 -bottom-16 size-36 rounded-full border-2 border-tinta bg-zaitun-brand"></div>
                <x-hias jenis="daun" class="absolute right-5 bottom-4 size-14 rotate-12 text-zaitun-muda" />
                <x-hias jenis="bunga" class="absolute right-24 bottom-5 size-9 text-rose" />
                <x-hias jenis="kilau" class="absolute bottom-6 left-7 size-6 text-oranye" />
                <span class="relative self-start rounded-full border-2 border-tinta bg-rose px-3 py-0.5 font-display text-sm font-semibold text-tinta">Konsep keseluruhan</span>
                <h3 class="relative font-display text-[32px] leading-tight font-bold sm:text-4xl">Secret Garden</h3>
                <p class="relative max-w-md text-base leading-relaxed text-krem/95 sm:text-[17px]">
                    Taman rahasia yang hangat dan menyenangkan, didominasi warna hijau. Perjalanan menuju dunia kuliah itu seperti merawat taman:
                    menemukan potensi, mempersiapkan diri, lalu menumbuhkan masa depan. Setiap perjalanan punya proses sebelum sampai ke tujuan.
                </p>
            </article>

            {{-- Angka ringkas --}}
            <dl class="grid grid-cols-2 gap-4" aria-label="Ringkasan Campus Expo 2027">
                @foreach ($angka as [$kunci, $label, $warna, $miring])
                    <div class="flex flex-col justify-center gap-0.5 rounded-3xl border-2 border-tinta px-4 py-4 shadow-pop sm:px-5 {{ $warna }} {{ $miring }}" data-reveal>
                        <dd class="font-display text-[44px] leading-none font-bold tabular-nums sm:text-5xl" data-hitung="{{ $jumlah[$kunci] }}">{{ $jumlah[$kunci] }}</dd>
                        <dt class="order-last text-sm font-bold">{{ $label }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Lima segmen acara --}}
        <div class="flex flex-col gap-4">
            <h3 class="font-display text-2xl font-bold sm:text-3xl" data-reveal>5 keseruan yang menunggumu</h3>
            <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
                @foreach ($segmen as $i => [$ikon, $jenis, $nama, $teks, $warna, $lebar])
                    <li class="kartu-pop relative flex flex-col gap-2 p-5 {{ $warna }} {{ $lebar }}" data-reveal>
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex size-12 items-center justify-center rounded-2xl border-2 border-tinta bg-white text-tinta shadow-pop-sm">
                                <x-ikon :name="$ikon" class="size-6" />
                            </span>
                            <span class="font-display text-[40px] leading-none font-bold opacity-25" aria-hidden="true">0{{ $i + 1 }}</span>
                        </div>
                        <span class="mt-1 text-xs font-extrabold tracking-[0.14em] uppercase">{{ $jenis }}</span>
                        <h4 class="font-display text-[23px] leading-tight font-bold">{{ $nama }}</h4>
                        <p class="text-[15px] leading-relaxed">{{ $teks }}</p>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- Tujuan acara, dari sudut pandang siswa --}}
        <div class="flex flex-col gap-4" data-reveal>
            <h3 class="font-display text-2xl font-bold sm:text-3xl">Yang kamu bawa pulang</h3>
            <ul class="flex flex-wrap gap-2.5">
                @foreach ($tujuan as $t)
                    <li class="inline-flex items-center gap-2 rounded-full border-2 border-tinta bg-white py-2 pr-4 pl-2 text-[15px] font-bold">
                        <span class="flex size-6 items-center justify-center rounded-full bg-zaitun text-white"><x-ikon name="centang" class="size-4" /></span>
                        {{ $t }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
<x-gelombang warna="text-krem" latar="bg-zaitun-muda" balik />
