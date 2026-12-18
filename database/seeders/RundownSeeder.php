<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi Jadwal dengan rundown kasar dua hari (database/data/rundown.php).
 * Hanya mengisi kalau panitia belum memasukkan jadwal sendiri; baris contoh lama ([Contoh] ...) dihapus.
 */
class RundownSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jadwal')->where('judul', 'like', '[Contoh]%')->delete();

        if (DB::table('jadwal')->exists()) {
            return;
        }

        $sekarang = now();
        $baris = [];
        foreach (require database_path('data/rundown.php') as $tanggal => $acara) {
            foreach ($acara as [$mulai, $selesai, $judul, $utama, $keterangan]) {
                $baris[] = [
                    'judul' => $judul,
                    'tanggal' => $tanggal,
                    'waktu_mulai' => $mulai,
                    'waktu_selesai' => $selesai,
                    'lokasi' => null,
                    'kampus_id' => null,
                    'keterangan' => $keterangan,
                    'acara_utama' => $utama,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ];
            }
        }

        DB::table('jadwal')->insert($baris);
    }
}
