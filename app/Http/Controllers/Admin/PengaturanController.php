<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        return view('admin.pengaturan', ['p' => Pengaturan::semua()]);
    }

    public function update(Request $request): RedirectResponse
    {
        // Username boleh diketik dengan @ di depannya; yang disimpan tanpa @.
        $request->merge([
            'instagram' => ltrim(trim((string) $request->input('instagram')), '@'),
            'tiktok' => ltrim(trim((string) $request->input('tiktok')), '@'),
        ]);

        $data = $request->validate([
            'nama_acara' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:600'],
            'tanggal_acara' => ['required', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal_acara'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            // Acara beberapa hari: jam selesai di hari terakhir boleh lebih awal dari jam mulai hari pertama.
            'jam_selesai' => ['nullable', 'date_format:H:i', Rule::when(fn () => blank($request->input('tanggal_selesai')) || $request->input('tanggal_selesai') === $request->input('tanggal_acara'), 'after:jam_mulai')],
            'lokasi' => ['required', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'peta_lokasi' => ['required', 'string', 'max:200'],
            'penyelenggara' => ['nullable', 'string', 'max:150'],
            'instagram' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9._]+$/'],
            'tiktok' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9._]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
        ]);

        foreach ($data as $kunci => $nilai) {
            Pengaturan::simpan($kunci, $nilai ?? '');
        }

        return redirect()->route('admin.pengaturan.edit')->with('status', 'Pengaturan acara disimpan.');
    }
}
