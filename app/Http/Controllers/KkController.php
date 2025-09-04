<?php

namespace App\Http\Controllers;

use App\Models\Anggota_keluarga;
use App\Models\Kepalakeluarga;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class KkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        $allkk = KepalaKeluarga::all();
        return view('pages.datakk.index', compact('allkk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penduduk = Penduduk::all();
        $kk = Kepalakeluarga::all();
        return view('pages.datakk.create', compact('penduduk', 'kk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'no_kk' => 'required|max:16',
            'penduduk_id' => 'required',

        ]);
        // simpan data
        Kepalakeluarga::create($validatedData);

        //redirect ke index datakk
        return redirect()->route('datakk.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $anggota = Anggota_keluarga::where('kepalakeluarga_id', $id)->get();
        $kk = KepalaKeluarga::with('penduduk')->findOrFail($id);
        return view('pages.datakk.show', compact('kk', 'anggota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $penduduk = Penduduk::all();
        $anggota = Anggota_keluarga::where('kepalakeluarga_id', $id)->get();
        $kk = KepalaKeluarga::with('penduduk')->findOrFail($id);
        return view('pages.datakk.edit', compact('kk', 'anggota', 'penduduk'));

        //         public function edit($id)
        // {
        // $anggota = AnggotaKeluarga::findOrFail($id);
        // $penduduks = Penduduk::all(); // kalau mau pilih penduduk lagi
        // $kk = KepalaKeluarga::all();  // kalau mau pilih KK

        // return view('anggotakeluarga.edit', compact('anggota', 'penduduks', 'kk'));
        // }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'no_kk' => 'required|string|max:16',
            'penduduk_id' => 'required|exists:penduduks,id',
        ]);

        $kk = KepalaKeluarga::findOrFail($id);
        $kk->update([
            'no_kk' => $request->no_kk,
            'penduduk_id' => $request->penduduk_id,
        ]);

        return redirect()->route('datakk.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kepalakeluarga $kk)
    {

        $kk->delete();
        return redirect()->route('datakk.index');
    }

    //     public function destroy($id)
    // {
    //     $anggota = AnggotaKeluarga::findOrFail($id);
    //     $kk_id = $anggota->kepalakeluarga_id;
    //     $anggota->delete();

    //     return redirect()->route('datakk.show', $kk_id)
    //                      ->with('success', 'Data anggota keluarga berhasil dihapus');
    // }
}
