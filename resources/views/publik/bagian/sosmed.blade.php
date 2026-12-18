{{-- Media sosial panitia (Instagram, TikTok). Akun diatur di panel admin → Pengaturan; yang kosong tidak ditampilkan. --}}
@php $sosmed = \App\Models\Pengaturan::sosmed(); @endphp
@if ($sosmed)
    <x-gelombang warna="text-magenta-tua" latar="bg-krem" />
    <section id="sosmed" class="relative isolate overflow-hidden bg-magenta-tua py-12 text-white sm:py-16" aria-labelledby="judul-sosmed">
        <div class="pointer-events-none absolute -top-24 -right-20 -z-10 hidden size-72 rounded-full border-2 border-tinta bg-magenta md:block" aria-hidden="true"></div>
        <x-hias jenis="bintang" class="absolute bottom-8 left-[5%] hidden size-9 -rotate-12 text-oranye md:block" />

        <div class="wadah grid gap-7 md:grid-cols-2 md:items-center">
            <div class="flex flex-col gap-3" data-reveal>
                <span class="label-stiker"><x-hias jenis="kilau" class="size-3.5 text-white" /> Media sosial</span>
                <h2 id="judul-sosmed" class="judul-bagian text-white">Ikuti update <span class="text-rose">Campus Expo</span></h2>
                <p class="max-w-md text-base leading-relaxed text-white/90">Info kampus yang hadir, rundown, dan dokumentasi hari H diumumkan lebih dulu di akun panitia.</p>
            </div>

            <ul class="grid gap-4">
                @foreach ($sosmed as $akun)
                    <li data-reveal>
                        <a href="{{ $akun['url'] }}" target="_blank" rel="noopener noreferrer"
                           class="kartu-pop group flex h-full items-center gap-4 p-4 text-tinta transition-[translate,box-shadow] duration-150 hover:-translate-y-0.5 hover:shadow-pop-lg sm:p-5">
                            <span @class([
                                'flex size-14 shrink-0 items-center justify-center rounded-2xl border-2 border-tinta',
                                'bg-rose text-tinta' => $akun['ikon'] === 'instagram',
                                'bg-tinta text-white' => $akun['ikon'] !== 'instagram',
                            ])>
                                <x-ikon :name="$akun['ikon']" class="size-7" />
                            </span>
                            <span class="flex min-w-0 flex-1 flex-col">
                                <span class="text-xs font-extrabold tracking-wide text-redup uppercase">{{ $akun['nama'] }}</span>
                                <span class="truncate font-display text-xl font-bold">{{ $akun['akun'] }}</span>
                                <span class="text-sm text-redup">{{ $akun['ajakan'] }}</span>
                            </span>
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-oranye">
                                <x-ikon name="luar" class="size-[18px]" />
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    <x-gelombang warna="text-oranye-muda" latar="bg-magenta-tua" balik />
@endif
