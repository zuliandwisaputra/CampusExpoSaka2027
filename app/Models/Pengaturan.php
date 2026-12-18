<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use App\Support\PublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Pengaturan acara dalam bentuk kunci–nilai (nama acara, tanggal, lokasi, kontak, sosmed). */
class Pengaturan extends Model
{
    use FlushesPublicCache;

    public const DEFAULTS = [
        'nama_acara' => 'Campus Expo SMAN 1 Kandanghaur 2027',
        'tagline' => 'Explore the Landscape of Your Future',
        'deskripsi' => 'Jelajahi dunia kampus bareng alumni SMAN 1 Kandanghaur: talkshow, sharing session, parade kampus, dan booth interaktif berhadiah. Temukan jurusan dan kampus yang cocok untuk masa depanmu.',
        'tanggal_acara' => '2027-01-13',
        'tanggal_selesai' => '2027-01-14',
        'jam_mulai' => '07:45',
        'jam_selesai' => '',
        'lokasi' => 'SMA Negeri 1 Kandanghaur',
        'alamat' => 'Jl. Pantura Karanganyar, Kec. Kandanghaur, Kab. Indramayu, Jawa Barat 45254',
        'peta_lokasi' => 'SMA Negeri 1 Kandanghaur, Indramayu',
        'penyelenggara' => 'Ikatan Keluarga Alumni SMA Negeri 1 Kandanghaur',
        'instagram' => 'campusexposaka_',
        'tiktok' => 'campusexposaka_',
        'email' => 'campusexposman1kandanghaur@gmail.com',
        // Kotak pesan anonim: '1' terbuka, '0' ditutup (diatur di admin → Pesan anonim).
        'pesan_anonim' => '1',
    ];

    protected $table = 'pengaturan';

    protected $fillable = ['kunci', 'nilai'];

    /** @var array<string, string|null>|null */
    private static ?array $memo = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::$memo = null);
    }

    public static function semua(): array
    {
        if (self::$memo === null) {
            $tersimpan = PublicCache::remember('pengaturan', fn () => static::query()->pluck('nilai', 'kunci')->all(), 3600);
            self::$memo = array_merge(self::DEFAULTS, array_filter($tersimpan, fn ($v) => $v !== null));
        }

        return self::$memo;
    }

    public static function ambil(string $kunci, ?string $default = null): ?string
    {
        $nilai = self::semua()[$kunci] ?? null;

        return blank($nilai) ? $default : $nilai;
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        self::$memo = null;
    }

    public static function lupakan(): void
    {
        self::$memo = null;
    }

    /** Waktu mulai acara untuk hitung mundur. Jam belum diputuskan → dianggap 07.00 WIB. */
    public static function waktuAcara(): Carbon
    {
        $tanggal = self::ambil('tanggal_acara', self::DEFAULTS['tanggal_acara']);
        $jam = self::ambil('jam_mulai', '07:00');

        return Carbon::parse("{$tanggal} {$jam}", config('app.timezone'));
    }

    public static function tanggalMulai(): Carbon
    {
        return Carbon::parse(self::ambil('tanggal_acara', self::DEFAULTS['tanggal_acara']), config('app.timezone'))->startOfDay();
    }

    /** Hari terakhir acara. Kosong atau lebih awal dari tanggal mulai → acara satu hari. */
    public static function tanggalSelesai(): Carbon
    {
        $mulai = self::tanggalMulai();
        $selesai = self::ambil('tanggal_selesai');

        if (! $selesai) {
            return $mulai->copy();
        }

        $selesai = Carbon::parse($selesai, config('app.timezone'))->startOfDay();

        return $selesai->lessThan($mulai) ? $mulai->copy() : $selesai;
    }

    /**
     * Tanggal acara untuk ditampilkan, misalnya "13–14 Januari 2027" atau "Rabu, 13 Januari 2027".
     * $lengkap menambahkan nama hari ("Rabu–Kamis, 13–14 Januari 2027").
     */
    public static function labelTanggal(bool $lengkap = false): string
    {
        $mulai = self::tanggalMulai();
        $selesai = self::tanggalSelesai();

        if ($mulai->isSameDay($selesai)) {
            return $mulai->translatedFormat($lengkap ? 'l, j F Y' : 'j F Y');
        }

        $hari = $lengkap ? $mulai->translatedFormat('l').'–'.$selesai->translatedFormat('l').', ' : '';

        if ($mulai->isSameMonth($selesai)) {
            return $hari.$mulai->format('j').'–'.$selesai->translatedFormat('j F Y');
        }

        return $hari.$mulai->translatedFormat('j F').' – '.$selesai->translatedFormat('j F Y');
    }

    public static function acaraSudahLewat(): bool
    {
        return now()->greaterThan(self::tanggalSelesai()->endOfDay());
    }

    /** Kata kunci atau koordinat lokasi untuk Google Maps (diatur di Pengaturan acara). */
    public static function petaKueri(): string
    {
        return self::ambil('peta_lokasi', self::DEFAULTS['peta_lokasi']);
    }

    /** Peta yang ditanam di beranda. Tidak butuh API key. */
    public static function petaEmbedUrl(): string
    {
        return 'https://maps.google.com/maps?q='.rawurlencode(self::petaKueri()).'&z=16&output=embed';
    }

    /**
     * Akun media sosial panitia yang sudah diisi, untuk footer dan bagian "Ikuti kami".
     *
     * @return list<array{nama: string, ikon: string, akun: string, url: string, ajakan: string}>
     */
    public static function sosmed(): array
    {
        $daftar = [];

        if ($ig = self::ambil('instagram')) {
            $daftar[] = ['nama' => 'Instagram', 'ikon' => 'instagram', 'akun' => '@'.$ig,
                'url' => 'https://www.instagram.com/'.rawurlencode($ig).'/', 'ajakan' => 'Info dan pengumuman terbaru'];
        }

        if ($tiktok = self::ambil('tiktok')) {
            $daftar[] = ['nama' => 'TikTok', 'ikon' => 'tiktok', 'akun' => '@'.$tiktok,
                'url' => 'https://www.tiktok.com/@'.rawurlencode($tiktok), 'ajakan' => 'Video seputar Campus Expo'];
        }

        return $daftar;
    }

    public static function petaUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(self::petaKueri());
    }

    public static function petaArahUrl(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode(self::petaKueri());
    }
}
