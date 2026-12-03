<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\PesanAnonim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Kotak masuk pesan anonim. Semua admin boleh membaca dan menandai; hapus dan buka/tutup kotak hanya super admin. */
class PesanController extends Controller
{
    public function index(Request $request): View
    {
        $tampil = in_array($request->query('tampil'), ['baru', 'penting'], true) ? $request->query('tampil') : 'semua';

        $pesan = PesanAnonim::query()
            ->when($tampil === 'baru', fn ($q) => $q->baru())
            ->when($tampil === 'penting', fn ($q) => $q->where('penting', true))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pesan.index', [
            'pesan' => $pesan,
            'tampil' => $tampil,
            'jumlah' => [
                'semua' => PesanAnonim::count(),
                'baru' => PesanAnonim::baru()->count(),
                'penting' => PesanAnonim::where('penting', true)->count(),
            ],
            'terbuka' => PesanAnonim::terbuka(),
        ]);
    }

    /** Tandai sudah/belum dibaca, atau penting/tidak penting. */
    public function update(Request $request, PesanAnonim $pesan): RedirectResponse
    {
        $aksi = $request->validate(['aksi' => ['required', Rule::in(['dibaca', 'penting'])]])['aksi'];

        if ($aksi === 'dibaca') {
            $pesan->update(['dibaca_at' => $pesan->sudah_dibaca ? null : now()]);
            $status = $pesan->sudah_dibaca ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.';
        } else {
            $pesan->update(['penting' => ! $pesan->penting]);
            $status = $pesan->penting ? 'Pesan ditandai penting.' : 'Tanda penting dilepas.';
        }

        return back()->with('status', $status);
    }

    public function bacaSemua(): RedirectResponse
    {
        $jumlah = PesanAnonim::baru()->update(['dibaca_at' => now()]);

        return back()->with('status', $jumlah.' pesan ditandai sudah dibaca.');
    }

    public function destroy(PesanAnonim $pesan): RedirectResponse
    {
        $pesan->delete();

        return back()->with('status', 'Pesan dihapus.');
    }

    /** Buka atau tutup kotak pesan di website (misalnya kalau sedang banyak spam). */
    public function status(Request $request): RedirectResponse
    {
        $buka = $request->boolean('buka');
        Pengaturan::simpan('pesan_anonim', $buka ? '1' : '0');

        return back()->with('status', $buka ? 'Kotak pesan dibuka lagi.' : 'Kotak pesan ditutup. Pengunjung tidak bisa mengirim pesan sampai dibuka lagi.');
    }
}
