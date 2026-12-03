<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Divisi extends Model
{
    use FlushesPublicCache, HasSlug;

    protected $table = 'divisi';

    protected $fillable = ['nama', 'slug', 'deskripsi', 'urutan'];

    /**
     * Warna kartu tiap divisi (kelas Tailwind): pita gelap/berwarna dan latar muda untuk foto.
     * Divisi kerja bergiliran memakai warna logo; BPH hitam-oranye sebagai pimpinan.
     */
    private const WARNA = [
        ['bg-zaitun text-krem', 'bg-zaitun-muda'],
        ['bg-magenta-tua text-white', 'bg-rose-muda'],
        ['bg-oranye text-tinta', 'bg-oranye-muda'],
        ['bg-rose text-tinta', 'bg-rose-muda'],
        ['bg-oranye-tua text-white', 'bg-oranye-muda'],
        ['bg-mauve-tua text-white', 'bg-rose-muda'],
    ];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** @return array{pita: string, muda: string} */
    public function getWarnaAttribute(): array
    {
        if ($this->slug === 'bph') {
            return ['pita' => 'bg-tinta text-oranye', 'muda' => 'bg-oranye-muda'];
        }

        [$pita, $muda] = self::WARNA[max(0, (int) $this->urutan - 1) % count(self::WARNA)];

        return ['pita' => $pita, 'muda' => $muda];
    }

    /** Nama pendek untuk judul kartu: "Divisi Acara" → "Acara". */
    public function getNamaPendekAttribute(): string
    {
        return $this->slug === 'bph' ? 'Pengurus Harian' : (string) preg_replace('/^Divisi\s+/i', '', $this->nama);
    }

    /** Koordinator divisi = anggota yang jabatannya "Ketua Divisi" (di BPH: Project Officer). */
    public function koordinator(): ?Anggota
    {
        return $this->anggota->first(fn (Anggota $a) => $a->ditampilkan && in_array($a->peran, ['po', 'ketua'], true));
    }
}
