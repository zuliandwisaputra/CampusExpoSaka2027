<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Pesan anonim dari pengunjung website. Hanya isi dan waktu yang disimpan (tanpa nama, IP, atau perangkat). */
class PesanAnonim extends Model
{
    public const MAKS_HURUF = 500;

    protected $table = 'pesan_anonim';

    protected $fillable = ['isi', 'penting', 'dibaca_at'];

    protected function casts(): array
    {
        return ['penting' => 'boolean', 'dibaca_at' => 'datetime'];
    }

    public function scopeBaru(Builder $query): Builder
    {
        return $query->whereNull('dibaca_at');
    }

    public function getSudahDibacaAttribute(): bool
    {
        return $this->dibaca_at !== null;
    }

    /** Pengunjung boleh mengirim pesan kecuali super admin menutup kotak pesan. */
    public static function terbuka(): bool
    {
        return Pengaturan::ambil('pesan_anonim', '1') === '1';
    }
}
