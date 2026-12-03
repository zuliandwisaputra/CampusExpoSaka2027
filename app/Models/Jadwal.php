<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    use FlushesPublicCache;

    protected $table = 'jadwal';

    protected $fillable = ['judul', 'tanggal', 'waktu_mulai', 'waktu_selesai', 'lokasi', 'kampus_id', 'keterangan', 'acara_utama'];

    protected function casts(): array
    {
        return ['acara_utama' => 'boolean', 'tanggal' => 'date'];
    }

    /** Urut per tanggal (yang belum bertanggal paling akhir), lalu jam mulai. */
    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END')
            ->orderBy('tanggal')->orderBy('waktu_mulai')->orderBy('id');
    }

    public function kampus(): BelongsTo
    {
        return $this->belongsTo(Kampus::class);
    }

    public function getJamAttribute(): string
    {
        $mulai = substr((string) $this->waktu_mulai, 0, 5);
        $selesai = $this->waktu_selesai ? substr((string) $this->waktu_selesai, 0, 5) : null;

        return $selesai ? "{$mulai}–{$selesai}" : $mulai;
    }
}
