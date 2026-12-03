<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Anggota extends Model
{
    use FlushesPublicCache;

    protected $table = 'anggota';

    /** Urutan peran dari yang tertinggi. */
    public const PERAN = ['po', 'vpo', 'sekretaris', 'bendahara', 'ketua', 'anggota'];

    /** Pilihan jabatan di formulir admin (tetap boleh diketik bebas). */
    public const PILIHAN_JABATAN = [
        'Project Officer', 'Vice Project Officer', 'Sekretaris 1', 'Sekretaris 2',
        'Bendahara 1', 'Bendahara 2', 'Ketua Divisi', 'Anggota',
    ];

    protected $fillable = [
        'nama', 'foto', 'kampus_id', 'divisi_id', 'jurusan', 'angkatan', 'jabatan',
        'instagram', 'linkedin', 'no_hp', 'ditampilkan',
    ];

    /** Nomor HP tidak pernah ikut terserialisasi ke luar panel admin. */
    protected $hidden = ['no_hp'];

    protected function casts(): array
    {
        return ['ditampilkan' => 'boolean'];
    }

    public function kampus(): BelongsTo
    {
        return $this->belongsTo(Kampus::class);
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    /** Hanya anggota berstatus tampil yang muncul di halaman publik. */
    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('ditampilkan', true);
    }

    /**
     * Urutan jabatan: Project Officer, Vice Project Officer, sekretaris, bendahara,
     * ketua divisi, lalu anggota. Dalam jabatan yang sama urut nama.
     */
    public function scopeUrutJabatan(Builder $query): Builder
    {
        return $query->orderByRaw(
            "CASE
                WHEN LOWER(jabatan) LIKE 'project officer%' OR LOWER(jabatan) LIKE 'ketua pelaksana%' THEN 0
                WHEN LOWER(jabatan) LIKE 'vice project officer%' OR LOWER(jabatan) LIKE 'wakil ketua pelaksana%' THEN 1
                WHEN LOWER(jabatan) LIKE 'sekretaris%' THEN 2
                WHEN LOWER(jabatan) LIKE 'bendahara%' THEN 3
                WHEN LOWER(jabatan) LIKE 'ketua%' THEN 4
                ELSE 5
            END"
        )->orderBy('jabatan')->orderBy('nama');
    }

    /**
     * Peran dari teks jabatan: po (Project Officer = ketua acara), vpo (wakilnya),
     * sekretaris, bendahara, ketua (ketua divisi), atau anggota.
     */
    public function getPeranAttribute(): string
    {
        $jabatan = Str::lower(trim((string) $this->jabatan));

        return match (true) {
            Str::startsWith($jabatan, ['project officer', 'ketua pelaksana']) => 'po',
            Str::startsWith($jabatan, ['vice project officer', 'wakil ketua pelaksana']) => 'vpo',
            Str::startsWith($jabatan, 'sekretaris') => 'sekretaris',
            Str::startsWith($jabatan, 'bendahara') => 'bendahara',
            Str::startsWith($jabatan, 'ketua') => 'ketua',
            default => 'anggota',
        };
    }

    /** Angka urutan peran, sama dengan scopeUrutJabatan. */
    public function getUrutanPeranAttribute(): int
    {
        return array_search($this->peran, self::PERAN, true);
    }

    /** Ketua divisi (bukan Project Officer). */
    public function getIsKetuaAttribute(): bool
    {
        return $this->peran === 'ketua';
    }

    /** Project Officer dan Vice Project Officer: pemimpin acara. */
    public function getIsPimpinanAttribute(): bool
    {
        return in_array($this->peran, ['po', 'vpo'], true);
    }

    /** Pengurus inti: BPH (PO, VPO, sekretaris, bendahara) dan ketua divisi. */
    public function getIsIntiAttribute(): bool
    {
        return $this->peran !== 'anggota';
    }

    public function getFotoUrlAttribute(): string
    {
        return Media::url($this->foto, 'anggota');
    }

    public function getInstagramUrlAttribute(): ?string
    {
        return $this->instagram ? 'https://www.instagram.com/'.$this->instagram.'/' : null;
    }

    public function getInisialAttribute(): string
    {
        return collect(explode(' ', $this->nama))->filter()->take(2)
            ->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))->implode('');
    }

    public function getDataBelumLengkapAttribute(): array
    {
        return array_keys(array_filter([
            'foto' => Media::isDummy($this->foto),
            'kampus' => blank($this->kampus_id),
            'jurusan' => blank($this->jurusan),
            'angkatan' => blank($this->angkatan),
        ]));
    }
}
