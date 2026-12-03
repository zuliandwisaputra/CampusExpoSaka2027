{{-- Divisi: kartu digeser ke samping berisi tugas dan ketua divisi. Tombolnya menyaring daftar anggota ke divisi itu.
     BPH tidak ikut di sini karena sudah tampil di atas (Project Officer, Vice Project Officer, sekretaris, bendahara). --}}
@php
    $divisiKerja = $divisi->where('slug', '!=', 'bph')->values();
@endphp
<section id="divisi" class="scroll-mt-20 pt-4 pb-14 sm:pb-20" aria-labelledby="judul-divisi">
    <div class="wadah flex flex-col gap-5">
        <div class="flex flex-col gap-1" data-reveal>
            <h3 id="judul-divisi" class="font-display text-2xl font-bold sm:text-3xl">{{ $divisiKerja->count() }} divisi, satu tim</h3>
            <p class="max-w-2xl text-base leading-relaxed text-redup">Tugas setiap divisi dan ketuanya. Ketuk tombol di kartu untuk melihat anggota divisi itu.</p>
        </div>

        <x-geser id="geser-divisi" label="Daftar divisi" kecepatan="50">
            @foreach ($divisiKerja as $d)
                @php
                    $koordinator = $d->koordinator();
                    $warna = $d->warna;
                @endphp
                <article class="kartu-pop flex flex-col overflow-hidden">
                    <div class="latar-titik relative border-b-2 border-tinta px-5 pt-4 pb-5 {{ $warna['pita'] }}">
                        <span class="text-xs font-extrabold tracking-[0.14em] uppercase">Divisi {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h4 class="mt-1 pr-20 font-display text-2xl leading-tight font-bold text-balance">{{ $d->nama_pendek }}</h4>
                        <span class="absolute top-3.5 right-4 rotate-6 rounded-full border-2 border-tinta bg-white px-2.5 py-0.5 text-xs font-extrabold text-tinta shadow-pop-sm">{{ $d->anggota->count() }} orang</span>
                    </div>

                    <div class="flex flex-1 flex-col gap-4 p-5">
                        @if ($d->deskripsi)
                            <p class="text-[15px] leading-relaxed text-redup">{{ $d->deskripsi }}</p>
                        @endif

                        @if ($d->anggota->count() > 1)
                            <div class="flex items-center gap-2.5" aria-hidden="true">
                                <span class="flex -space-x-3">
                                    @foreach ($d->anggota->take(5) as $a)
                                        <img src="{{ $a->foto_url }}" alt="" width="36" height="36" loading="lazy" decoding="async" class="size-9 rounded-full border-2 border-tinta bg-foto object-cover">
                                    @endforeach
                                </span>
                                @if ($d->anggota->count() > 5)
                                    <span class="flex h-9 items-center rounded-full border-2 border-tinta px-2.5 text-xs font-extrabold {{ $warna['muda'] }}">+{{ $d->anggota->count() - 5 }}</span>
                                @endif
                            </div>
                        @endif

                        @if ($koordinator)
                            <div class="flex items-center gap-3 rounded-2xl border-2 border-tinta p-3 {{ $warna['muda'] }}">
                                <img src="{{ $koordinator->foto_url }}" alt="Foto {{ $koordinator->nama }}" width="48" height="48" loading="lazy" class="size-12 rounded-full border-2 border-tinta bg-foto object-cover">
                                <div class="flex min-w-0 flex-col">
                                    <span class="inline-flex items-center gap-1 text-xs font-extrabold tracking-wide uppercase"><x-ikon name="bendera" class="size-3.5" /> Ketua divisi</span>
                                    <span class="font-display text-[17px] leading-snug font-bold">{{ $koordinator->nama }}</span>
                                    <span class="truncate text-xs font-semibold text-redup">{{ $koordinator->kampus?->nama ?? 'Kampus menyusul' }}</span>
                                </div>
                            </div>
                        @endif
                        <a href="#anggota" class="tombol-putih mt-auto" data-pilih-divisi="{{ $d->id }}">Lihat anggota divisi <x-ikon name="panah" class="size-[18px]" /></a>
                    </div>
                </article>
            @endforeach
        </x-geser>
    </div>
</section>
