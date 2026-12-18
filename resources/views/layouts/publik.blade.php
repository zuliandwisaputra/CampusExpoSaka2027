@php
    $p = \App\Models\Pengaturan::semua();
    $judulHalaman = trim($__env->yieldContent('judul'));
    $judulLengkap = $judulHalaman !== '' ? $judulHalaman.' · '.$p['nama_acara'] : $p['nama_acara'];
    $deskripsi = trim($__env->yieldContent('deskripsi')) ?: ($p['deskripsi'] ?? '');
    $gambar = trim($__env->yieldContent('gambar')) ?: asset('images/brand/pratinjau-link.jpg');
    $diBeranda = request()->routeIs('beranda');
    // Situs one page: menu menggulir ke bagian di halaman utama.
    $menu = [
        ['pengumuman', 'Info'],
        ['konsep', 'Konsep'],
        ['jadwal', 'Jadwal'],
        ['kampus', 'Kampus'],
        ['panitia', 'Panitia'],
        ['galeri', 'Galeri'],
        ['faq', 'FAQ'],
        ['lokasi', 'Lokasi'],
    ];
    $menuHp = [['beranda', 'Beranda'], ...$menu, ['fotobooth', 'Fotobooth'], ['pesan', 'Pesan anonim']];
    $tautan = fn (string $id) => ($diBeranda ? '' : route('beranda')).'#'.$id;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4B5425">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <title>{{ $judulLengkap }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($deskripsi, 160) }}">
    <meta name="author" content="{{ config('campus.pembuat') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Judul, deskripsi, dan gambar pratinjau saat link dibagikan ke WhatsApp. --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $p['nama_acara'] }}">
    <meta property="og:title" content="{{ $judulLengkap }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($deskripsi, 200) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $gambar }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Tandai bahwa JavaScript aktif untuk animasi scroll. Kalau skrip utama gagal dimuat,
         semua elemen tetap ditampilkan setelah 2,5 detik. --}}
    <script>document.documentElement.classList.add('js');setTimeout(function(){if(!window.ceAnimasi)document.documentElement.classList.add('tanpa-animasi')},2500);</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col">
    <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-white focus:px-4 focus:py-3 focus:font-semibold">Langsung ke isi</a>

    {{-- Latar header solid (tanpa efek blur) supaya scroll tetap mulus di HP kelas bawah. --}}
    <header class="sticky top-0 z-30 border-b-2 border-tinta bg-krem" data-header>
        <div class="wadah flex items-center justify-between gap-3 py-2.5">
            <a href="{{ $tautan('beranda') }}" class="flex min-w-0 items-center gap-2" aria-label="Campus Expo 2027, ke beranda">
                <img src="{{ asset('images/brand/logo-mark.webp') }}" alt="" width="160" height="156" class="h-10 w-auto shrink-0 sm:h-11">
                <span class="flex flex-col leading-none max-[359px]:hidden">
                    <span class="font-display text-[20px] font-bold whitespace-nowrap text-magenta-tua sm:text-[21px]">Campus Expo</span>
                    <span class="mt-0.5 text-[10px] font-extrabold tracking-[0.06em] whitespace-nowrap text-zaitun uppercase sm:text-[11px] sm:tracking-[0.1em]">2027 · SMAN 1 Kandanghaur</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden xl:block">
                <ul class="flex items-center gap-1">
                    @foreach ($menu as [$id, $label])
                        <li>
                            <a href="{{ $tautan($id) }}" data-nav="{{ $id }}"
                               class="inline-flex min-h-11 items-center rounded-full border-2 border-transparent px-3 font-display text-base font-semibold text-tinta transition-colors duration-200 hover:border-tinta hover:bg-white">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ $diBeranda ? '#fotobooth/mulai' : route('beranda').'#fotobooth/mulai' }}" @if ($diBeranda) data-buka-dialog="dialog-fotobooth" @endif
                   class="tombol-magenta min-h-11 px-3 text-base sm:px-4" aria-label="Buka fotobooth">
                    <x-ikon name="kamera" class="size-5" /> <span class="hidden sm:inline">Fotobooth</span>
                </a>
                <button type="button" class="flex size-11 items-center justify-center rounded-full border-2 border-tinta bg-white xl:hidden" data-menu-toggle aria-controls="menu-hp" aria-expanded="false" aria-label="Buka menu">
                    <x-ikon name="menu" class="size-[22px]" />
                </button>
            </div>
        </div>

        <nav id="menu-hp" aria-label="Navigasi utama" class="max-h-[calc(100dvh-68px)] overflow-y-auto border-t-2 border-tinta xl:hidden" hidden>
            <ul class="wadah grid grid-cols-2 gap-2.5 py-4 sm:grid-cols-3">
                @foreach ($menuHp as [$id, $label])
                    <li>
                        <a href="{{ $tautan($id) }}" data-nav="{{ $id }}" data-tutup-menu
                           class="flex min-h-12 items-center rounded-2xl border-2 border-tinta bg-white px-4 font-display text-[17px] font-semibold shadow-pop-sm">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </header>

    <main id="isi" class="flex-1">
        @yield('isi')
    </main>

    <footer class="border-t-2 border-tinta bg-zaitun-tua text-krem">
        <div aria-hidden="true" class="flex h-3 border-b-2 border-tinta">
            <div class="flex-[3] bg-zaitun-brand"></div>
            <div class="flex-[2] bg-magenta"></div>
            <div class="flex-1 bg-oranye"></div>
        </div>
        <div class="wadah grid gap-8 py-10 md:grid-cols-[1.4fr_1fr]">
            <div class="flex flex-col items-start gap-3">
                <div class="flex items-center gap-3">
                    <span class="flex size-16 shrink-0 items-center justify-center rounded-full border-2 border-tinta bg-krem p-2">
                        <img src="{{ asset('images/brand/logo-mark.webp') }}" alt="" width="160" height="156" loading="lazy" class="h-auto w-full">
                    </span>
                    <span class="flex flex-col">
                        <span class="font-display text-2xl font-bold">Campus Expo 2027</span>
                        <span class="text-sm font-bold text-rose">{{ $p['tagline'] }}</span>
                    </span>
                </div>
                <p class="max-w-md text-sm leading-relaxed text-[#E6E3CF]">
                    {{ $p['penyelenggara'] }}<br>{{ $p['alamat'] }}
                </p>
                <a href="{{ $tautan('lokasi') }}" class="inline-flex min-h-10 items-center gap-1.5 text-sm font-bold text-rose hover:text-white"><x-ikon name="lokasi" class="size-4" /> Lihat peta lokasi</a>
                <div class="flex flex-wrap gap-2">
                    @foreach (\App\Models\Pengaturan::sosmed() as $akun)
                        <a href="{{ $akun['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $akun['nama'] }} {{ $akun['akun'] }}" class="inline-flex min-h-11 items-center gap-2 rounded-full border-2 border-krem/40 px-3.5 text-sm font-bold hover:border-krem hover:bg-white/10">
                            <x-ikon :name="$akun['ikon']" /> {{ $akun['nama'] }}
                        </a>
                    @endforeach
                    @if ($p['email'])
                        <a href="mailto:{{ $p['email'] }}" class="inline-flex min-h-11 items-center gap-2 rounded-full border-2 border-krem/40 px-3.5 text-sm font-bold break-all hover:border-krem hover:bg-white/10">
                            <x-ikon name="email" /> Email panitia
                        </a>
                    @endif
                </div>
            </div>
            <nav aria-label="Navigasi bawah">
                <ul class="grid grid-cols-2 gap-x-6 gap-y-1 text-[15px] font-semibold sm:grid-cols-3">
                    @foreach ($menuHp as [$id, $label])
                        <li><a href="{{ $tautan($id) }}" class="inline-flex min-h-10 items-center text-[#E6E3CF] hover:text-white">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>
        <div class="border-t border-white/15">
            {{-- Jarak kanan supaya teks tidak tertutup tombol "kembali ke atas" di layar yang sempit. --}}
            <div class="wadah flex flex-col gap-1.5 py-4 pr-20 text-xs text-[#E6E3CF] sm:flex-row sm:items-center sm:justify-between sm:gap-4 xl:pr-6">
                <p>&copy; {{ date('Y') }} Panitia Campus Expo SMAN 1 Kandanghaur. “{{ $p['tagline'] }}”</p>
                <p class="shrink-0">Dibuat oleh <span class="font-bold text-krem">{{ config('campus.pembuat') }}</span></p>
            </div>
        </div>
    </footer>

    <button type="button" class="ke-atas flex size-12 items-center justify-center rounded-full border-2 border-tinta bg-oranye text-tinta shadow-pop-sm hover:bg-[#FFA43D]" data-ke-atas tabindex="-1" aria-label="Kembali ke atas">
        <x-ikon name="atas" />
    </button>

    @stack('dialog')
</body>
</html>
