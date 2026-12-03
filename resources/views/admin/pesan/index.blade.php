@extends('layouts.admin')

@section('judul', 'Pesan anonim')

@php
    $user = auth()->user();
    $tautan = rtrim(route('beranda'), '/').'/#pesan';
    $akunIg = \App\Models\Pengaturan::ambil('instagram');
    $tab = ['semua' => 'Semua', 'baru' => 'Belum dibaca', 'penting' => 'Penting'];
@endphp

@section('isi')
    <x-admin.judul judul="Pesan anonim" pengantar="Pesan dari pengunjung website tanpa nama (seperti NGL). Hanya isi dan waktu kirim yang tersimpan, jadi pengirimnya memang tidak bisa diketahui.">
        @if ($jumlah['baru'] > 0)
            <form method="post" action="{{ route('admin.pesan.baca-semua') }}">
                @csrf
                <button type="submit" class="tombol-garis"><x-ikon name="centang" class="size-[18px]" /> Tandai semua dibaca</button>
            </form>
        @endif
    </x-admin.judul>

    <div class="kartu mb-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <p class="flex items-center gap-2 text-sm font-semibold">
                Kotak pesan di website:
                @if ($terbuka)
                    <span class="rounded-full bg-[#EEF6EA] px-2.5 py-0.5 text-xs font-bold text-[#24451C]">Terbuka</span>
                @else
                    <span class="rounded-full bg-rose-muda px-2.5 py-0.5 text-xs font-bold text-mauve-tua">Ditutup</span>
                @endif
            </p>
            <p class="mt-1 text-[13px] text-redup">Bagikan link ini di bio atau Story Instagram supaya orang bisa langsung mengirim pesan:</p>
            <p class="mt-1 truncate font-mono text-[13px] text-zaitun">{{ $tautan }}</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="tombol-garis" data-salin="{{ $tautan }}"><x-ikon name="salin" class="size-[18px]" /> <span data-salin-label>Salin link</span></button>
            @can('super-admin')
                <form method="post" action="{{ route('admin.pesan.status') }}" @if ($terbuka) data-confirm="Tutup kotak pesan? Pengunjung tidak bisa mengirim pesan sampai dibuka lagi." @endif>
                    @csrf
                    <input type="hidden" name="buka" value="{{ $terbuka ? 0 : 1 }}">
                    <button type="submit" class="{{ $terbuka ? 'tombol-garis' : 'tombol-zaitun' }}">
                        <x-ikon name="{{ $terbuka ? 'kunci' : 'centang' }}" class="size-[18px]" /> {{ $terbuka ? 'Tutup kotak pesan' : 'Buka kotak pesan' }}
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <nav aria-label="Saring pesan" class="mb-3 flex flex-wrap gap-2">
        @foreach ($tab as $kunci => $label)
            <a href="{{ route('admin.pesan.index', $kunci === 'semua' ? [] : ['tampil' => $kunci]) }}" @class([
                'inline-flex min-h-11 items-center gap-2 rounded-xl px-3.5 text-sm font-medium',
                'bg-zaitun text-white' => $tampil === $kunci,
                'border border-garis bg-white hover:bg-krem-tua' => $tampil !== $kunci,
            ]) @if ($tampil === $kunci) aria-current="page" @endif>
                {{ $label }}
                <span @class(['rounded-full px-2 py-px text-xs font-bold', 'bg-white/20' => $tampil === $kunci, 'bg-krem-tua' => $tampil !== $kunci])>{{ $jumlah[$kunci] }}</span>
            </a>
        @endforeach
    </nav>

    <ul class="kartu divide-y divide-garis">
        @forelse ($pesan as $item)
            <li @class(['flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-start', 'bg-[#FFF7F9]' => ! $item->sudah_dibaca])>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-redup">
                        @unless ($item->sudah_dibaca)
                            <span class="rounded-full bg-magenta px-2 py-0.5 font-bold text-white">Baru</span>
                        @endunless
                        @if ($item->penting)
                            <span class="inline-flex items-center gap-1 rounded-full bg-oranye-muda px-2 py-0.5 font-bold text-tinta"><x-ikon name="bintang" class="size-3.5" /> Penting</span>
                        @endif
                        <time datetime="{{ $item->created_at->toIso8601String() }}" title="{{ $item->created_at->translatedFormat('l, j F Y H.i') }}">
                            {{ $item->created_at->translatedFormat('j M Y, H.i') }} · {{ $item->created_at->diffForHumans() }}
                        </time>
                    </div>
                    <p class="mt-1.5 text-[15px] leading-relaxed break-words whitespace-pre-line text-tinta">{{ $item->isi }}</p>
                </div>
                <div class="flex shrink-0 gap-2">
                    <form method="post" action="{{ route('admin.pesan.update', $item) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="aksi" value="dibaca">
                        <button type="submit" class="flex size-11 items-center justify-center rounded-xl border border-garis-tua bg-white hover:bg-krem-tua"
                                aria-label="{{ $item->sudah_dibaca ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}" title="{{ $item->sudah_dibaca ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}">
                            <x-ikon name="{{ $item->sudah_dibaca ? 'sembunyi' : 'centang' }}" class="size-[18px]" />
                        </button>
                    </form>
                    <form method="post" action="{{ route('admin.pesan.update', $item) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="aksi" value="penting">
                        <button type="submit" @class(['flex size-11 items-center justify-center rounded-xl border', 'border-oranye bg-oranye-muda' => $item->penting, 'border-garis-tua bg-white hover:bg-krem-tua' => ! $item->penting])
                                aria-label="{{ $item->penting ? 'Lepas tanda penting' : 'Tandai penting' }}" aria-pressed="{{ $item->penting ? 'true' : 'false' }}" title="Penting">
                            <x-ikon name="bintang" class="size-[18px]" />
                        </button>
                    </form>
                    <button type="button" class="inline-flex min-h-11 items-center gap-1.5 rounded-xl border border-garis-tua bg-white px-3 text-sm font-medium hover:bg-krem-tua disabled:opacity-60"
                            data-story-pesan="{{ $item->isi }}" data-id="{{ $item->id }}" data-logo="{{ asset('images/brand/logo-campus-expo.png') }}"
                            data-akun="{{ $akunIg ? '@'.$akunIg : '' }}" data-tautan="{{ preg_replace('#^https?://#', '', $tautan) }}">
                        <x-ikon name="instagram" class="size-[18px]" /> Gambar Story
                    </button>
                    @can('super-admin')
                        <x-admin.hapus :action="route('admin.pesan.destroy', $item)" pesan="Hapus pesan ini? Pesan yang dihapus tidak bisa dikembalikan." label="Hapus pesan" kecil />
                    @endcan
                </div>
            </li>
        @empty
            <li class="flex flex-col items-center gap-2 p-8 text-center text-sm text-redup">
                <x-ikon name="obrolan" class="size-8 text-garis-tua" />
                @if ($tampil === 'semua')
                    Belum ada pesan. Bagikan link di atas di Instagram supaya pengunjung mulai mengirim pesan.
                @else
                    Tidak ada pesan di sini.
                @endif
            </li>
        @endforelse
    </ul>

    <div class="mt-4">{{ $pesan->links() }}</div>

    <p class="mt-4 text-[13px] text-redup">
        <strong>Gambar Story</strong> membuat gambar 9:16 berisi pesan itu. Unggah ke Instagram Story, lalu tulis jawaban panitia di ruang kosong di bawah kartunya.
        @cannot('super-admin') Menghapus pesan dan menutup kotak pesan hanya bisa dilakukan super admin. @endcannot
    </p>
@endsection
