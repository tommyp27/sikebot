<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allpekerjaan = Pekerjaan::all();
        return view('pages.pekerjaan.index', compact('allpekerjaan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.pekerjaan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'pekerjaan' => 'required|max:100',
        ]);
        // simpan data
        Pekerjaan::create($validatedData);

        //redirect ke index pekerjaan
        return redirect()->route('pekerjaan.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Pekerjaan $pekerjaan)
    {
        return view('pages.pekerjaan.show', compact('pekerjaan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pekerjaan $pekerjaan)
    {
    
        return view('pages.pekerjaan.edit', compact('pekerjaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pekerjaan $pekerjaan)
    {
    
        //buat validasi
        $validatedData = $request->validate([
            'pekerjaan' => 'required|max:100',
        ]);
        //update data
        $pekerjaan->update($validatedData);

        //redirect ke index pekerjaan
        return redirect()->route('pekerjaan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pekerjaan $pekerjaan)
    {
        $pekerjaan->delete();
        return redirect()->route('pekerjaan.index');
    }

}
