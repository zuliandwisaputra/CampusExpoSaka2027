<?php

namespace Tests\Feature;

use App\Models\Divisi;
use App\Models\Pengaturan;
use App\Models\PesanAnonim;
use App\Models\User;
use Database\Seeders\KontenAwalSeeder;
use Database\Seeders\PanitiaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PesanAnonimTest extends TestCase
{
    use RefreshDatabase;

    private User $super;

    private User $koordinator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([PanitiaSeeder::class, KontenAwalSeeder::class]);
        Pengaturan::lupakan();

        $this->super = User::create([
            'name' => 'Super', 'email' => 'super@test.id', 'password' => 'rahasia123', 'role' => 'super_admin',
        ]);
        $this->koordinator = User::create([
            'name' => 'Nayla', 'email' => 'acara@test.id', 'password' => 'rahasia123', 'role' => 'koordinator',
            'divisi_id' => Divisi::where('slug', 'acara')->value('id'),
        ]);
    }

    public function test_beranda_menampilkan_kotak_pesan(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('id="pesan"', false)
            ->assertSee('action="'.route('pesan.kirim').'"', false)
            ->assertSee('name="isi"', false)
            ->assertSee('maxlength="'.PesanAnonim::MAKS_HURUF.'"', false)
            ->assertSee('href="#pesan"', false);
    }

    public function test_pesan_terkirim_lewat_json_dan_form_biasa(): void
    {
        $this->postJson('/pesan', ['isi' => "  Kak,   boleh bawa   teman dari SMA lain?\r\n\r\n\r\n\r\nMakasih  "])
            ->assertOk()->assertJson(['message' => 'Pesan terkirim.']);

        $this->post('/pesan', ['isi' => 'Semangat panitia!'])
            ->assertRedirect(route('beranda').'#pesan')
            ->assertSessionHas('pesan_terkirim', true);

        $this->assertSame(2, PesanAnonim::count());
        $pertama = PesanAnonim::oldest('id')->first();
        $this->assertSame("Kak, boleh bawa teman dari SMA lain?\n\nMakasih", $pertama->isi);
        $this->assertFalse($pertama->sudah_dibaca);
        $this->assertFalse($pertama->penting);
    }

    public function test_pesan_kosong_atau_terlalu_panjang_ditolak(): void
    {
        $this->postJson('/pesan', ['isi' => '   '])->assertStatus(422)->assertJsonPath('errors.isi.0', 'Tulis pesanmu dulu ya.');
        $this->postJson('/pesan', ['isi' => str_repeat('a', PesanAnonim::MAKS_HURUF + 1)])->assertStatus(422);

        $this->post('/pesan', ['isi' => ''])
            ->assertRedirect(route('beranda').'#pesan')
            ->assertSessionHasErrors('isi');

        $this->assertSame(0, PesanAnonim::count());
    }

    public function test_bot_yang_mengisi_kolom_jebakan_tidak_disimpan(): void
    {
        $this->postJson('/pesan', ['isi' => 'Promo murah klik link', 'situs' => 'https://spam.example'])->assertOk();

        $this->assertSame(0, PesanAnonim::count());
    }

    public function test_pengiriman_dibatasi_supaya_tidak_dispam(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/pesan', ['isi' => 'Pesan ke-'.$i])->assertOk();
        }
        $this->postJson('/pesan', ['isi' => 'Pesan ke-6'])->assertStatus(429);

        $this->assertSame(5, PesanAnonim::count());
    }

    public function test_tidak_menyimpan_identitas_pengirim(): void
    {
        $kolom = Schema::getColumnListing('pesan_anonim');
        sort($kolom);

        $this->assertSame(['created_at', 'dibaca_at', 'id', 'isi', 'penting', 'updated_at'], $kolom);
    }

    public function test_kotak_pesan_yang_ditutup_menolak_pesan(): void
    {
        Pengaturan::simpan('pesan_anonim', '0');

        $this->get('/')->assertOk()->assertSee('Kotak pesan sedang ditutup')->assertDontSee('name="isi"', false);
        $this->postJson('/pesan', ['isi' => 'Halo'])->assertForbidden();
        $this->assertSame(0, PesanAnonim::count());
    }

    public function test_tamu_tidak_bisa_membuka_kotak_masuk(): void
    {
        $pesan = PesanAnonim::create(['isi' => 'Halo']);

        $this->get('/admin/pesan')->assertRedirect('/admin/login');
        $this->patch('/admin/pesan/'.$pesan->id, ['aksi' => 'penting'])->assertRedirect('/admin/login');
        $this->delete('/admin/pesan/'.$pesan->id)->assertRedirect('/admin/login');
    }

    public function test_koordinator_bisa_membaca_dan_menandai_tapi_tidak_menghapus(): void
    {
        $pesan = PesanAnonim::create(['isi' => 'Kapan pendaftaran dibuka?']);
        PesanAnonim::create(['isi' => 'Pesan lain']);

        $this->actingAs($this->koordinator)->get('/admin')->assertOk()->assertSee('2 pesan anonim baru');
        $this->actingAs($this->koordinator)->get('/admin/pesan')->assertOk()
            ->assertSee('Kapan pendaftaran dibuka?')
            ->assertSee('data-story-pesan="Kapan pendaftaran dibuka?"', false)
            ->assertDontSee('Tutup kotak pesan')
            ->assertDontSee('value="DELETE"', false);

        $this->actingAs($this->koordinator)->patch('/admin/pesan/'.$pesan->id, ['aksi' => 'dibaca'])->assertSessionHas('status');
        $this->actingAs($this->koordinator)->patch('/admin/pesan/'.$pesan->id, ['aksi' => 'penting']);
        $pesan->refresh();
        $this->assertTrue($pesan->sudah_dibaca);
        $this->assertTrue($pesan->penting);

        $this->actingAs($this->koordinator)->get('/admin/pesan?tampil=baru')->assertOk()
            ->assertSee('Pesan lain')->assertDontSee('Kapan pendaftaran dibuka?');
        $this->actingAs($this->koordinator)->get('/admin/pesan?tampil=penting')->assertOk()
            ->assertSee('Kapan pendaftaran dibuka?')->assertDontSee('Pesan lain');

        $this->actingAs($this->koordinator)->patch('/admin/pesan/'.$pesan->id, ['aksi' => 'dibaca']);
        $this->assertFalse($pesan->fresh()->sudah_dibaca);

        $this->actingAs($this->koordinator)->post('/admin/pesan/baca-semua');
        $this->assertSame(0, PesanAnonim::baru()->count());

        $this->actingAs($this->koordinator)->delete('/admin/pesan/'.$pesan->id)->assertForbidden();
        $this->actingAs($this->koordinator)->post('/admin/pesan/status', ['buka' => 0])->assertForbidden();
        $this->assertSame(2, PesanAnonim::count());
        $this->assertTrue(PesanAnonim::terbuka());
    }

    public function test_super_admin_bisa_menghapus_dan_menutup_kotak_pesan(): void
    {
        $pesan = PesanAnonim::create(['isi' => 'Spam']);

        $this->actingAs($this->super)->get('/admin/pesan')->assertOk()->assertSee('Tutup kotak pesan');
        $this->actingAs($this->super)->delete('/admin/pesan/'.$pesan->id)->assertSessionHas('status');
        $this->assertSame(0, PesanAnonim::count());

        $this->actingAs($this->super)->post('/admin/pesan/status', ['buka' => 0]);
        Pengaturan::lupakan();
        $this->assertFalse(PesanAnonim::terbuka());
        $this->actingAs($this->super)->get('/admin/pesan')->assertSee('Buka kotak pesan');

        $this->actingAs($this->super)->post('/admin/pesan/status', ['buka' => 1]);
        Pengaturan::lupakan();
        $this->assertTrue(PesanAnonim::terbuka());
    }

    public function test_isi_pesan_tidak_dijalankan_sebagai_html(): void
    {
        PesanAnonim::create(['isi' => '<script>alert(1)</script><b>tebal</b>']);

        $this->actingAs($this->super)->get('/admin/pesan')->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
