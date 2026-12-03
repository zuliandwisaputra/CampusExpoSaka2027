{{-- Divisi: kartu digeser ke samping berisi tugas dan ketua divisi. Tombolnya menyaring daftar anggota ke divisi itu.
     BPH tidak ikut di sini karena sudah tampil di atas (Project Officer, Vice Project Officer, sekretaris, bendahara). --}}
@php
    $divisiKerja = $divisi->where('slug', '!=', 'bph')->values();
    $warnaDivisi = ['bg-white', 'bg-oranye-muda', 'bg-zaitun-muda', 'bg-white', 'bg-oranye-muda', 'bg-zaitun-muda'];
@endphp
<section id="divisi" class="scroll-mt-20 pt-4 pb-14 sm:pb-20" aria-labelledby="judul-divisi">
    <div class="wadah flex flex-col gap-5">
        <div class="flex flex-col gap-1" data-reveal>
            <h3 id="judul-divisi" class="font-display text-2xl font-bold sm:text-3xl">{{ $divisiKerja->count() }} divisi, satu tim</h3>
            <p class="max-w-2xl text-base leading-relaxed text-redup">Tugas setiap divisi dan ketuanya. Ketuk tombol di kartu untuk melihat anggota divisi itu.</p>
        </div>

        <x-geser id="geser-divisi" label="Daftar divisi" kecepatan="50">
            @foreach ($divisiKerja as $d)
                @php $koordinator = $d->koordinator(); @endphp
                <article class="kartu-pop flex flex-col gap-3 p-5 {{ $warnaDivisi[$loop->index % count($warnaDivisi)] }}">
                    <div class="flex items-start justify-between gap-3">
                        <h4 class="font-display text-xl leading-snug font-bold">{{ $d->nama }}</h4>
                        <span class="shrink-0 rounded-full border-2 border-tinta bg-white px-2.5 py-0.5 text-xs font-bold">{{ $d->anggota->count() }} orang</span>
                    </div>
                    @if ($d->deskripsi)
                        <p class="text-[15px] leading-relaxed text-redup">{{ $d->deskripsi }}</p>
                    @endif
                    @if ($koordinator)
                        <div class="flex items-center gap-3 rounded-2xl border-2 border-tinta bg-white p-3">
                            <img src="{{ $koordinator->foto_url }}" alt="Foto {{ $koordinator->nama }}" width="48" height="48" loading="lazy" class="size-12 rounded-full border-2 border-tinta bg-foto object-cover">
                            <div class="flex min-w-0 flex-col">
                                <span class="text-xs font-extrabold text-zaitun uppercase">Ketua divisi</span>
                                <span class="font-bold">{{ $koordinator->nama }}</span>
                                <span class="truncate text-xs font-semibold text-redup">{{ $koordinator->kampus?->nama }}</span>
                            </div>
                        </div>
                    @endif
                    <a href="#anggota" class="tombol-putih mt-auto" data-pilih-divisi="{{ $d->id }}">Lihat anggota divisi <x-ikon name="panah" class="size-[18px]" /></a>
                </article>
            @endforeach
        </x-geser>
    </div>
</section>
