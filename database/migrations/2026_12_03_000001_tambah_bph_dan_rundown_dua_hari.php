<?php

use App\Models\Pengaturan;
use App\Support\PublicCache;
use Database\Seeders\RundownSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/*
 * Revisi besar Campus Expo 2027:
 * - Badan Pengurus Harian (Project Officer, Vice Project Officer, sekretaris, bendahara) sebagai divisi "bph".
 *   Kampus anggota boleh kosong karena kampus salah satu bendahara belum diketahui.
 * - Jadwal punya tanggal, karena rundown terdiri dari dua hari (13 dan 14 Januari 2027).
 * - Tanggal acara, deskripsi, dan FAQ disesuaikan dengan konsep CAMPUSCAPE.
 *
 * Bagian data hanya berjalan di database yang sudah berisi data panitia (instalasi lama).
 * Database baru diisi lewat seeder seperti biasa (php artisan migrate --seed).
 */
return new class extends Migration
{
    private const DESKRIPSI_LAMA = 'Kumpul alumni SMAN 1 Kandanghaur dari berbagai kampus dengan sesi tanya jawab seputar kampus, tanpa stand. Tanya langsung soal jurusan, jalur masuk, dan kehidupan kuliah.';

    /** Jawaban FAQ lama yang diganti, hanya kalau belum pernah diubah panitia. */
    private const FAQ_LAMA = [
        'Kapan Campus Expo diadakan?' => 'Senin, 18 Januari 2027. Jam mulai dan selesai akan diumumkan panitia di halaman Jadwal.',
        'Acaranya seperti apa?' => 'Kumpul alumni SMAN 1 Kandanghaur dari berbagai kampus dengan sesi tanya jawab seputar kampus. Tidak ada stand, jadi kamu bisa langsung bertanya ke kakak alumni.',
        'Bagaimana cara menghubungi kakak alumni?' => 'Buka halaman Anggota atau detail kampus. Kalau alumni sudah mengisi Instagram atau LinkedIn, ikonnya muncul di kartu profil mereka.',
    ];

    public function up(): void
    {
        // Langkah skema dicek dulu supaya migration aman dijalankan ulang.
        $kampusId = collect(Schema::getColumns('anggota'))->firstWhere('name', 'kampus_id');
        if (! ($kampusId['nullable'] ?? false)) {
            Schema::table('anggota', function (Blueprint $table) {
                $table->unsignedBigInteger('kampus_id')->nullable()->change();
            });
        }

        if (! Schema::hasColumn('jadwal', 'tanggal')) {
            Schema::table('jadwal', function (Blueprint $table) {
                $table->date('tanggal')->nullable()->after('judul')->index();
            });
        }

        if (DB::table('divisi')->exists()) {
            $this->tambahBph();
            (new RundownSeeder)->run();
            $this->perbaruiPengaturan();
            $this->perbaruiFaq();
        }

        // Perubahan lewat query builder tidak memicu event model, jadi cache halaman publik dibersihkan manual.
        PublicCache::flush();
    }

    public function down(): void
    {
        Schema::table('jadwal', function (Blueprint $table) {
            $table->dropIndex(['tanggal']);
            $table->dropColumn('tanggal');
        });
        // Kolom kampus_id sengaja tetap boleh kosong: anggota tanpa kampus tidak bisa dikembalikan otomatis.
    }

    private function tambahBph(): void
    {
        $data = require database_path('data/panitia.php');
        $sekarang = now();

        $bph = DB::table('divisi')->where('slug', 'bph')->value('id');
        if (! $bph) {
            [$nama, $deskripsi] = $data['divisi']['bph'];
            $bph = DB::table('divisi')->insertGetId([
                'nama' => $nama, 'slug' => 'bph', 'deskripsi' => $deskripsi, 'urutan' => 0,
                'created_at' => $sekarang, 'updated_at' => $sekarang,
            ]);
        }

        $namaAda = DB::table('anggota')->pluck('nama')->map(fn ($n) => Str::lower(trim($n)))->all();

        foreach ($data['anggota'] as [$nama, $kampusKey, $divisiKey, $jabatan]) {
            if ($divisiKey !== 'bph' || in_array(Str::lower($nama), $namaAda, true)) {
                continue;
            }

            $kampusId = $kampusKey
                ? DB::table('kampus')->where('nama', $data['kampus'][$kampusKey][0])->value('id')
                : null;

            DB::table('anggota')->insert([
                'nama' => $nama, 'kampus_id' => $kampusId, 'divisi_id' => $bph, 'jabatan' => $jabatan,
                'ditampilkan' => true, 'created_at' => $sekarang, 'updated_at' => $sekarang,
            ]);
        }
    }

    private function perbaruiPengaturan(): void
    {
        $nilai = fn (string $kunci) => DB::table('pengaturan')->where('kunci', $kunci)->value('nilai');
        $simpan = fn (string $kunci, string $isi) => DB::table('pengaturan')->updateOrInsert(
            ['kunci' => $kunci],
            ['nilai' => $isi, 'updated_at' => now(), 'created_at' => now()],
        );

        // Tanggal lama (18 Januari) diganti hanya kalau panitia belum mengubahnya.
        $tanggal = $nilai('tanggal_acara');
        if ($tanggal === null || $tanggal === '2027-01-18') {
            $simpan('tanggal_acara', Pengaturan::DEFAULTS['tanggal_acara']);
            $simpan('tanggal_selesai', Pengaturan::DEFAULTS['tanggal_selesai']);

            if (blank($nilai('jam_mulai'))) {
                $simpan('jam_mulai', Pengaturan::DEFAULTS['jam_mulai']);
            }
        }

        if (in_array($nilai('deskripsi'), [null, self::DESKRIPSI_LAMA], true)) {
            $simpan('deskripsi', Pengaturan::DEFAULTS['deskripsi']);
        }
    }

    private function perbaruiFaq(): void
    {
        $baru = collect(require database_path('data/faq.php'))->mapWithKeys(fn ($f) => [$f[0] => $f[1]]);

        foreach (self::FAQ_LAMA as $pertanyaan => $jawabanLama) {
            DB::table('faq')->where('pertanyaan', $pertanyaan)->where('jawaban', $jawabanLama)
                ->update(['jawaban' => $baru[$pertanyaan], 'updated_at' => now()]);
        }

        $urutan = (int) DB::table('faq')->max('urutan');
        foreach (['Apa itu Seeds of Hope?', 'Bagaimana cara memakai fotobooth?'] as $pertanyaan) {
            if (DB::table('faq')->where('pertanyaan', $pertanyaan)->doesntExist()) {
                DB::table('faq')->insert([
                    'pertanyaan' => $pertanyaan, 'jawaban' => $baru[$pertanyaan], 'urutan' => ++$urutan,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }
};
