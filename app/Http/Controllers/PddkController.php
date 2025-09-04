<?php

namespace App\Http\Controllers;

use App\Models\Gdr;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Penduduk;
use App\Models\Perkawinan;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Shdk;
use Illuminate\Http\Request;

class PddkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $allpenduduk = Penduduk::all();
        return view('pages.penduduk.index', compact('allpenduduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penduduk = Penduduk::all();
        $pekerjaan = Pekerjaan::all();
        $pendidikan = Pendidikan::all();
        $perkawinan = Perkawinan::all();
        $gdr = Gdr::all();
        $shdk = Shdk::all();
        $rw = Rw::all();
        $rt = Rt::all();
        return view('pages.penduduk.create', compact(
            'penduduk',
            'pekerjaan',
            'pendidikan',
            'perkawinan',
            'gdr',
            'shdk',
            'rw',
            'rt',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'nik' => 'nullable|max:16',
            'nama' => 'required',
            'jk' => 'required',
            'tmpt_lhr' => 'required|max:100',
            'tgl_lhr' => 'required',
            'agama' => 'required',
            'ayah'  => 'required',
            'ibu'  => 'required',
            'alamat' => 'required',
            'gdr_id' => 'nullable',
            'pekerjaan_id' => 'required',
            'pendidikan_id' => 'required',
            'perkawinan_id' => 'required',
            'shdk_id' => 'required',
            'rw_id' => 'required',
            'rt_id' => 'required',
        ]);
        // simpan data
        Penduduk::create($validatedData);

        //redirect ke index penduduk
        return redirect()->route('penduduk.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penduduk $penduduk)
    {
        return view('penduduk.show', compact('penduduk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $penduduk = Penduduk::all();
        $pekerjaan = Pekerjaan::all();
        $pendidikan = Pendidikan::all();
        $perkawinan = Perkawinan::all();
        $gdr = Gdr::all();
        $shdk = Shdk::all();
        $rw = Rw::all();
        $rt = Rt::all();
        $penduduk = Penduduk::with('pekerjaan','pendidikan',
        'perkawinan','gdr','shdk','rw','rt')->findOrFail($id);
        return view('pages.penduduk.edit', compact('penduduk','pekerjaan','pendidikan',
        'perkawinan','gdr','shdk','rw','rt'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penduduk $penduduk)
    {

        //buat validasi
        $validatedData = $request->validate([
            'nik' => 'nullable|max:16',
            'nama' => 'required',
            'jk' => 'required',
            'tmpt_lhr' => 'required|max:100',
            'tgl_lhr' => 'required',
            'agama' => 'required',
            'ayah'  => 'required',
            'ibu'  => 'required',
            'alamat' => 'required',
            'gdr_id' => 'nullable',
            'pekerjaan_id' => 'required',
            'pendidikan_id' => 'required',
            'perkawinan_id' => 'required',
            'shdk_id' => 'required',
            'rw_id' => 'required',
            'rt_id' => 'required',
    ]);
        //update data
        $penduduk->update($validatedData);

        //redirect ke index penduduk
         return redirect()->route('penduduk.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penduduk $penduduk)
    {
        $penduduk->delete();
        return redirect()->route('penduduk.index');
    }
}
