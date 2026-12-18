<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\PesanAnonim;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Kotak pesan anonim (seperti NGL). Yang disimpan hanya isi pesan: tanpa nama, IP, atau perangkat.
 * Dibatasi throttle di route, dan kolom jebakan "situs" untuk bot (manusia tidak melihatnya).
 */
class PesanController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        if (! PesanAnonim::terbuka()) {
            return $this->balas($request, 'Kotak pesan sedang ditutup panitia. Coba lagi nanti ya.', 403);
        }

        $isi = trim(preg_replace('/[ \t]+/', ' ', str_replace("\r\n", "\n", (string) $request->input('isi'))));
        $validator = Validator::make(['isi' => $isi], [
            'isi' => ['required', 'string', 'min:2', 'max:'.PesanAnonim::MAKS_HURUF],
        ], [
            'isi.required' => 'Tulis pesanmu dulu ya.',
            'isi.min' => 'Pesannya kependekan, tambah sedikit lagi ya.',
            'isi.max' => 'Pesan maksimal '.PesanAnonim::MAKS_HURUF.' huruf.',
        ]);
        if ($validator->fails()) {
            return $this->balas($request, $validator->errors()->first('isi'), 422);
        }

        // Bot biasanya mengisi semua kolom, termasuk kolom tersembunyi ini. Pura-pura berhasil, tapi tidak disimpan.
        if (filled($request->input('situs'))) {
            return $this->balas($request);
        }

        PesanAnonim::create(['isi' => preg_replace("/\n{3,}/", "\n\n", $isi)]);

        return $this->balas($request);
    }

    private function balas(Request $request, ?string $galat = null, int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return $galat
                ? response()->json(['message' => $galat, 'errors' => ['isi' => [$galat]]], $status)
                : response()->json(['message' => 'Pesan terkirim.']);
        }

        $kembali = redirect()->to(route('beranda').'#pesan');

        return $galat
            ? $kembali->withErrors(['isi' => $galat])->withInput()
            : $kembali->with('pesan_terkirim', true);
    }
}
