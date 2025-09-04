<?php

// app/Http/Controllers/AnggotaKeluargaController.php

namespace App\Http\Controllers;

use App\Models\Anggota_keluarga; // atau AnggotaKeluarga (sesuaikan nama model kamu)
use App\Models\Kepalakeluarga;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class AnggotaKeluargaController extends Controller
{
    public function create(Request $request)
    {
        $kk_id = $request->get('kk_id');    // terima dari query string
        if (!$kk_id) {
            // fallback kalau user buka URL tanpa kk_id
            return redirect()->route('datakk.index')->with('error', 'KK tidak ditemukan.');
        }

        // dropdown penduduk yang bisa dipilih jadi anggota
        $penduduks = Penduduk::orderBy('nama')->get();

        return view('pages.anggotakeluarga.create', compact('kk_id', 'penduduks'));
    }

    public function store(Request $request)
    {
        // VALIDASI
        $validated = $request->validate([
            // NOTE: sesuaikan nama tabel & kolom fk sesuai migrasi kamu
            'kepalakeluarga_id' => 'required|exists:kepalakeluargas,id',
            'penduduk_id'       => 'required|exists:penduduks,id',
        ]);

        // SIMPAN
        Anggota_keluarga::create($validated);

        // KEMBALI KE HALAMAN SHOW KK
        return redirect()
            ->route('datakk.show', $request->kepalakeluarga_id)
            ->with('success', 'Anggota keluarga berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $anggota = Anggota_keluarga::findOrFail($id);
        $penduduks = Penduduk::all(); // kalau mau pilih penduduk lagi
        $kk = Kepalakeluarga::all();  // kalau mau pilih KK

        return view('pages.anggotakeluarga.edit', compact('anggota', 'penduduks', 'kk'));
    }

    public function destroy($id)
    {
        $anggota = Anggota_keluarga::findOrFail($id);
        $anggota->delete();

        return redirect()->route('datakk.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
