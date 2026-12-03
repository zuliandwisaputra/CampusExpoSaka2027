<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\Jadwal;
use App\Models\Kampus;
use App\Models\Pengaturan;
use App\Models\Pengumuman;
use Database\Seeders\KontenAwalSeeder;
use Database\Seeders\PanitiaSeeder;
use Database\Seeders\RundownSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([PanitiaSeeder::class, KontenAwalSeeder::class]);
        Pengaturan::lupakan();
    }

    public function test_situs_one_page_memuat_semua_bagian(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (['beranda', 'pengumuman', 'konsep', 'jadwal', 'kampus', 'panitia', 'anggota', 'divisi', 'fotobooth', 'galeri', 'faq', 'lokasi'] as $id) {
            $response->assertSee('id="'.$id.'"', false);
        }

        // Menu di header dan footer.
        foreach (['beranda', 'pengumuman', 'konsep', 'jadwal', 'kampus', 'panitia', 'fotobooth', 'galeri', 'faq', 'lokasi'] as $id) {
            $response->assertSee('href="#'.$id.'"', false);
        }
    }

    public function test_alamat_lama_dialihkan_ke_bagiannya(): void
    {
        $kampus = Kampus::where('singkatan', 'UPI')->first();
        $pengumuman = Pengumuman::first();

        foreach (['/kampus' => 'kampus', '/anggota' => 'anggota', '/divisi' => 'divisi', '/divisi/acara' => 'divisi',
            '/jadwal' => 'jadwal', '/pengumuman' => 'pengumuman', '/galeri' => 'galeri', '/faq' => 'faq'] as $lama => $bagian) {
            $this->get($lama)->assertRedirect(url('/').'#'.$bagian);
        }

        $this->get('/kampus/'.$kampus->slug)->assertRedirect(url('/').'#kampus/'.$kampus->slug);
        $this->get('/pengumuman/'.$pengumuman->slug)->assertRedirect(url('/').'#pengumuman/'.$pengumuman->slug);
    }

    public function test_data_panitia_dari_pdf_lengkap(): void
    {
        $this->assertSame(89, Anggota::count());
        $this->assertSame(31, Kampus::count());
        $this->assertSame(6, Anggota::where('jabatan', 'Ketua Divisi')->count());
        $this->assertSame(6, Anggota::whereRelation('divisi', 'slug', 'bph')->count());

        $this->get('/')
            ->assertSee('data-hitung="89"', false)
            ->assertSee('data-hitung="31"', false)
            ->assertSee('Zulian Dwi Saputra')
            ->assertSee('Explore the');
    }

    public function test_detail_kampus_ada_di_pop_up(): void
    {
        $kampus = Kampus::where('singkatan', 'Polindra')->first();

        $this->get('/')
            ->assertSee('data-hash="kampus/'.$kampus->slug.'"', false)
            ->assertSee('data-buka-dialog="dialog-kampus-'.$kampus->id.'"', false)
            ->assertSee('Alumni yang bisa kamu tanyai (9)');
    }

    public function test_daftar_bisa_disaring_tanpa_memuat_ulang(): void
    {
        $this->get('/')
            ->assertSee('data-saring="cari"', false)
            ->assertSee('data-saring-chip="jenis"', false)
            ->assertSee('data-jenis="politeknik"', false)
            ->assertSee('data-saring="divisi"', false);
    }

    public function test_daftar_panjang_digeser_ke_samping_dan_ada_tombol_ke_atas(): void
    {
        $response = $this->get('/');

        foreach (['geser-pengumuman', 'geser-kampus', 'geser-anggota', 'geser-divisi'] as $id) {
            $response->assertSee('id="'.$id.'"', false)->assertSee('aria-controls="'.$id.'"', false);
        }

        $response->assertSee('aria-label="Geser ke kanan"', false)
            ->assertSee('aria-label="Jeda geser otomatis"', false)
            ->assertSee('Lihat semua kampus')
            ->assertSee('Lihat semua anggota')
            ->assertSee('data-ke-atas', false)
            ->assertSee('aria-label="Kembali ke atas"', false);
    }

    public function test_kampus_kedinasan_masuk_kategori_politeknik(): void
    {
        $this->assertArrayNotHasKey('kedinasan', Kampus::JENIS);
        $this->assertSame(0, Kampus::where('jenis', 'kedinasan')->count());
        $this->assertSame('politeknik', Kampus::where('singkatan', 'Poltekesos')->value('jenis'));

        $this->get('/')
            ->assertDontSee('data-nilai="kedinasan"', false)
            ->assertSee('data-nilai="politeknik"', false);
    }

    public function test_anggota_yang_disembunyikan_tidak_tampil(): void
    {
        // Bukan nama pembuat website, karena nama itu selalu tampil di footer.
        $this->get('/')->assertSee('Aliyah Syifa Azzahra');

        Anggota::where('nama', 'Aliyah Syifa Azzahra')->first()->update(['ditampilkan' => false]);

        $this->get('/')->assertDontSee('Aliyah Syifa Azzahra');
    }

    public function test_nomor_hp_tidak_pernah_tampil_di_halaman_publik(): void
    {
        Anggota::where('nama', 'Nayla Putri Amelia')->first()->update(['no_hp' => '081299990000']);

        $this->get('/')->assertDontSee('081299990000');
    }

    public function test_ikon_media_sosial_hanya_muncul_kalau_diisi_dan_dibuka_di_tab_baru(): void
    {
        $this->get('/')->assertDontSee('instagram.com/nayla', false);

        Anggota::where('nama', 'Nayla Putri Amelia')->first()
            ->update(['instagram' => 'nayla.putri', 'linkedin' => 'https://www.linkedin.com/in/nayla']);

        $this->get('/')
            ->assertSee('href="https://www.instagram.com/nayla.putri/" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('href="https://www.linkedin.com/in/nayla" target="_blank" rel="noopener noreferrer"', false);
    }

    public function test_pengumuman_draf_tidak_tampil(): void
    {
        $draf = Pengumuman::create(['judul' => 'Rahasia panitia', 'isi' => 'Belum boleh tahu.', 'status' => 'draf']);

        $this->get('/')->assertDontSee('Rahasia panitia');
        $this->get('/pengumuman/'.$draf->slug)->assertNotFound();
    }

    public function test_isi_pengumuman_di_escape(): void
    {
        Pengumuman::create(['judul' => 'Uji', 'isi' => '<script>alert(1)</script>', 'status' => 'terbit']);

        $this->get('/')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_hitung_mundur_diganti_dokumentasi_setelah_acara_lewat(): void
    {
        $this->get('/')->assertSee('data-countdown', false)->assertDontSee('sedang berlangsung');

        // Acara dua hari: selama hari H tampil penanda "sedang berlangsung", bukan hitung mundur yang berhenti di nol.
        Pengaturan::simpan('tanggal_acara', now()->subDay()->format('Y-m-d'));
        Pengaturan::simpan('tanggal_selesai', now()->format('Y-m-d'));
        Pengaturan::simpan('jam_mulai', '00:00');

        $this->get('/')->assertDontSee('data-countdown', false)
            ->assertSee('Campus Expo sedang berlangsung!')
            ->assertSee('Hari ke-2 dari 2');

        // Setelah hari terakhir lewat, diganti foto dokumentasi.
        Pengaturan::simpan('tanggal_acara', now()->subDays(4)->format('Y-m-d'));
        Pengaturan::simpan('tanggal_selesai', now()->subDays(3)->format('Y-m-d'));

        $this->get('/')->assertDontSee('data-countdown', false)
            ->assertDontSee('sedang berlangsung')
            ->assertSee('Dokumentasi Campus Expo 2027');
    }

    public function test_beranda_menampilkan_lokasi_dengan_peta_yang_dimuat_saat_diketuk(): void
    {
        $html = $this->get('/')
            ->assertSee('Jl. Pantura Karanganyar')
            ->assertSee('https://www.google.com/maps/dir/?api=1&amp;destination=', false)
            ->assertSee('data-peta-muat', false)
            ->getContent();

        // Iframe Google Maps hanya ada sebagai cadangan <noscript>, tidak dimuat langsung.
        $tanpaNoscript = preg_replace('#<noscript>.*?</noscript>#s', '', $html);
        $this->assertStringNotContainsString('<iframe', $tanpaNoscript);
    }

    public function test_sosmed_instagram_dan_tiktok_panitia_tampil(): void
    {
        $this->get('/')
            ->assertSee('Ikuti update <span class="text-rose">Campus Expo</span>', false)
            ->assertSee('href="https://www.instagram.com/campusexposaka_/" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('href="https://www.tiktok.com/@campusexposaka_" target="_blank" rel="noopener noreferrer"', false);
    }

    public function test_nama_pembuat_website_tampil_di_footer(): void
    {
        $this->get('/')
            ->assertSee('Dibuat oleh <span class="font-bold text-krem">Zulian Dwi Saputra</span>', false)
            ->assertSee('<meta name="author" content="Zulian Dwi Saputra">', false);
    }

    public function test_pratinjau_link_whatsapp_tersedia(): void
    {
        $this->get('/')
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('images/brand/pratinjau-link.jpg', false)
            ->assertSee('rel="icon"', false);

        foreach (['images/brand/pratinjau-link.jpg', 'images/brand/logo-campus-expo.webp', 'images/brand/logo-mark.webp', 'favicon.ico', 'apple-touch-icon.png'] as $file) {
            $this->assertFileExists(public_path($file));
        }
    }

    public function test_foto_sekolah_lama_tidak_dipakai_lagi_di_beranda(): void
    {
        $this->get('/')
            ->assertDontSee('foto-sekolah', false)
            ->assertSee('images/brand/logo-campus-expo.webp', false)
            ->assertSee('Campuscape');
    }

    public function test_project_officer_dan_vice_punya_kartu_khusus(): void
    {
        $html = $this->get('/')
            ->assertSee('Ketua pelaksana Campus Expo 2027')
            ->assertSee('Wakil ketua pelaksana Campus Expo 2027')
            ->assertSee('Sekretaris &amp; bendahara', false)
            ->getContent();

        // Dian (PO) dan Renata (VPO) tampil di kartu pimpinan, sebelum kartu sekretaris dan bendahara.
        $posisiPo = strpos($html, 'Dian Fatimah Azzahra');
        $posisiVpo = strpos($html, 'Renata Zannatul Firdaus');
        $posisiSekretaris = strpos($html, 'Indy Rahayu');
        $this->assertNotFalse($posisiPo);
        $this->assertTrue($posisiPo < $posisiVpo && $posisiVpo < $posisiSekretaris);

        foreach (['Febri Fiansyah Saputra', 'Nessa Amanda', 'Luna Apriliani'] as $nama) {
            $this->assertStringContainsString($nama, $html);
        }

        // Kampus Luna belum diketahui.
        $this->assertStringContainsString('Kampus menyusul', $html);
        $this->assertNull(Anggota::where('nama', 'Luna Apriliani')->value('kampus_id'));
    }

    public function test_peran_dan_urutan_jabatan_panitia(): void
    {
        $peran = fn (string $jabatan) => (new Anggota(['jabatan' => $jabatan]))->peran;

        $this->assertSame('po', $peran('Project Officer'));
        $this->assertSame('vpo', $peran('Vice Project Officer'));
        $this->assertSame('sekretaris', $peran('Sekretaris 2'));
        $this->assertSame('bendahara', $peran('Bendahara 1'));
        $this->assertSame('ketua', $peran('Ketua Divisi'));
        $this->assertSame('anggota', $peran('Anggota'));

        $this->assertSame(
            ['Project Officer', 'Vice Project Officer', 'Sekretaris 1', 'Sekretaris 2', 'Bendahara 1', 'Bendahara 2'],
            Anggota::whereRelation('divisi', 'slug', 'bph')->urutJabatan()->pluck('jabatan')->all(),
        );

        // Divisi BPH tidak ikut daftar "divisi kerja", tapi tetap bisa dipakai menyaring anggota.
        $this->get('/')
            ->assertSee('6 divisi, satu tim')
            ->assertSee('<option value="'.Divisi::where('slug', 'bph')->value('id').'">Badan Pengurus Harian</option>', false);
    }

    public function test_rundown_dua_hari_tampil_dalam_tab(): void
    {
        $this->seed(RundownSeeder::class);

        $this->assertSame(20, Jadwal::whereDate('tanggal', '2027-01-13')->count());
        $this->assertSame(20, Jadwal::whereDate('tanggal', '2027-01-14')->count());

        $this->get('/')
            ->assertSee('role="tablist"', false)
            ->assertSee('id="panel-hari-1"', false)
            ->assertSee('id="panel-hari-2"', false)
            ->assertSee('Rabu, 13 Jan')
            ->assertSee('Kamis, 14 Jan')
            ->assertSeeInOrder(['Talkshow Future Horizon Sesi 1 (Kelas 11)', 'Talkshow Future Horizon Sesi 2 (Kelas 10)', 'Sharing Session: Campscape Talks', 'Parade Kampus'])
            ->assertSee('Acara utama');
    }

    public function test_label_tanggal_acara(): void
    {
        $this->assertSame('13–14 Januari 2027', Pengaturan::labelTanggal());
        $this->assertSame('Rabu–Kamis, 13–14 Januari 2027', Pengaturan::labelTanggal(true));

        // Satu hari kalau tanggal selesai dikosongkan (form admin menyimpan teks kosong).
        Pengaturan::simpan('tanggal_selesai', '');
        $this->assertSame('Rabu, 13 Januari 2027', Pengaturan::labelTanggal(true));

        // Beda bulan.
        Pengaturan::simpan('tanggal_acara', '2027-01-31');
        Pengaturan::simpan('tanggal_selesai', '2027-02-01');
        $this->assertSame('31 Januari – 1 Februari 2027', Pengaturan::labelTanggal());
    }

    public function test_fotobooth_punya_bingkai_sendiri_dan_ramean(): void
    {
        $html = $this->get('/')
            ->assertSee('id="dialog-fotobooth"', false)
            ->assertSee('data-hash="fotobooth/mulai"', false)
            ->assertSee('data-buka-dialog="dialog-fotobooth"', false)
            ->assertSee('data-logo="'.asset('images/brand/logo-campus-expo.png').'"', false)
            ->assertSee('name="fb-kategori" value="sendiri"', false)
            ->assertSee('name="fb-kategori" value="ramean"', false)
            ->assertSee('5 bingkai sendiri')
            ->assertSee('4 bingkai ramean')
            ->assertSee('data-fb-input="geng"', false)
            ->assertSee('data-fb-input="harapan"', false)
            ->assertSee('1080 × 1920 piksel (9:16)')
            ->getContent();

        preg_match_all('/name="fb-bingkai" value="([a-z]+)"/', $html, $diHalaman);
        $sendiri = ['taman', 'majalah', 'pass', 'wisuda', 'harapan'];
        $ramean = ['strip', 'kolase', 'squad', 'film'];
        $this->assertSame([...$sendiri, ...$ramean], $diHalaman[1]);

        foreach ($sendiri as $kunci) {
            $this->assertMatchesRegularExpression('/data-kategori="sendiri"[^>]*>\s*<input type="radio" name="fb-bingkai" value="'.$kunci.'"/', $html);
        }
        foreach ($ramean as $kunci) {
            $this->assertMatchesRegularExpression('/data-kategori="ramean"\s+hidden[^>]*>\s*<input type="radio" name="fb-bingkai" value="'.$kunci.'"/', $html);
        }

        // Setiap pilihan di halaman harus punya desain di bingkai.js (dan sebaliknya) serta gambar contoh.
        preg_match_all('/^    ([a-z]+): \{$/m', file_get_contents(resource_path('js/fotobooth/bingkai.js')), $diSkrip);
        $this->assertEqualsCanonicalizing($diHalaman[1], $diSkrip[1]);
        foreach ($diHalaman[1] as $kunci) {
            $this->assertFileExists(public_path("images/brand/fotobooth-{$kunci}.webp"));
        }
    }

    public function test_migration_revisi_memperbarui_instalasi_lama(): void
    {
        // Tiru database lama: tanpa BPH, tanpa rundown, tanggal acara 18 Januari, FAQ dan deskripsi lama.
        Anggota::whereRelation('divisi', 'slug', 'bph')->delete();
        Divisi::where('slug', 'bph')->delete();
        Pengaturan::simpan('tanggal_acara', '2027-01-18');
        Pengaturan::simpan('tanggal_selesai', null);
        DB::table('faq')->where('pertanyaan', 'Kapan Campus Expo diadakan?')
            ->update(['jawaban' => 'Senin, 18 Januari 2027. Jam mulai dan selesai akan diumumkan panitia di halaman Jadwal.']);
        DB::table('faq')->where('pertanyaan', 'Apa itu Seeds of Hope?')->delete();

        $migration = require database_path('migrations/2026_12_03_000001_tambah_bph_dan_rundown_dua_hari.php');
        $migration->up();
        Pengaturan::lupakan();

        $this->assertSame(89, Anggota::count());
        $this->assertSame(0, Divisi::where('slug', 'bph')->value('urutan'));
        $this->assertSame(40, Jadwal::count());
        $this->assertSame('2027-01-13', Pengaturan::ambil('tanggal_acara'));
        $this->assertSame('2027-01-14', Pengaturan::ambil('tanggal_selesai'));
        $this->assertStringStartsWith('Rabu–Kamis, 13–14 Januari 2027', DB::table('faq')->where('pertanyaan', 'Kapan Campus Expo diadakan?')->value('jawaban'));
        $this->assertTrue(DB::table('faq')->where('pertanyaan', 'Apa itu Seeds of Hope?')->exists());

        // Dijalankan ulang tidak menggandakan data.
        $migration->up();
        $this->assertSame(89, Anggota::count());
        $this->assertSame(40, Jadwal::count());
    }
}
