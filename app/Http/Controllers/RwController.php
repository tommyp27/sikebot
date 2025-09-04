<?php

namespace App\Http\Controllers;

use App\Models\Rw;
use Illuminate\Http\Request;

class RwController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allrw = Rw::all();
        return view('pages.rw.index', compact('allrw'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.rw.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'nama' => 'required|max:100',
            'nama_rw' => 'required',
            'periode' => 'required',

        ]);
        // simpan data
        Rw::create($validatedData);

        //redirect ke index rw
        return redirect()->route('rw.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Rw $rw)
    {
        return view('rw.show', compact('rw'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rw $rw)
    {
    
        return view('pages.rw.edit', compact('rw'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rw $rw)
    {
    
        //buat validasi
        $validatedData = $request->validate([
            'nama' => 'required|max:100',
            'nama_rw' => 'required',
            'periode' => 'required',
        ]);
        //update data
        $rw->update($validatedData);

        //redirect ke index rw
        return redirect()->route('rw.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rw $rw)
    {
        $rw->delete();
        return redirect()->route('rw.index');
    }
}
