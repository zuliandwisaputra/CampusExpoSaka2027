{{-- Panitia: Project Officer & Vice Project Officer (kartu khusus), sekretaris & bendahara, lalu daftar
     semua anggota dan divisi. Semuanya satu bagian "Panitia" di menu. --}}
<div id="panitia" class="relative scroll-mt-20 overflow-hidden bg-rose-muda">
    <x-hias jenis="bunga" class="absolute top-16 -right-4 size-16 text-white sm:size-20" />
    <x-hias jenis="daun" class="absolute top-80 -left-3 hidden size-12 rotate-45 text-zaitun-brand xl:block" />

    <section class="pt-14 pb-4 sm:pt-20" aria-labelledby="judul-panitia">
        <div class="wadah flex flex-col gap-6">
            @include('partials.kepala-bagian', [
                'id' => 'judul-panitia', 'label' => 'Panitia', 'warnaLabel' => 'bg-white',
                'judulHtml' => 'Orang-orang di balik <span class="text-magenta-tua">Campus Expo</span>',
                'pengantar' => 'Alumni SMAN 1 Kandanghaur dari berbagai kampus yang menyiapkan Campus Expo 2027. Dipimpin Project Officer dan Vice Project Officer, dibantu sekretaris, bendahara, dan ketua divisi.',
            ])

            @if ($pimpinan->isNotEmpty())
                <div class="grid gap-6 lg:grid-cols-2">
                    @foreach ($pimpinan as $a)
                        @include('partials.kartu-pimpinan', ['a' => $a])
                    @endforeach
                </div>
            @endif

            @if ($bph->isNotEmpty())
                <div class="flex flex-col gap-3 pt-2">
                    <h3 class="font-display text-2xl font-bold" data-reveal>Sekretaris &amp; bendahara</h3>
                    <div class="grid grid-cols-2 gap-x-3 gap-y-4 lg:grid-cols-4 lg:gap-x-4">
                        @foreach ($bph as $a)
                            @include('partials.kartu-bph', ['a' => $a])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @include('publik.bagian.anggota')
    @include('publik.bagian.divisi')
</div>
