<?php

namespace App\Http\Controllers;

use App\Models\Pendidikan;
use App\Models\Perkawinan;
use Illuminate\Http\Request;

class PerkawinanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allperkawinan = Perkawinan::all();
        return view('pages.perkawinan.index', compact('allperkawinan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.perkawinan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'status' => 'required|max:100',
        ]);
        // simpan data
        Perkawinan::create($validatedData);

        //redirect ke index perkawinan
        return redirect()->route('perkawinan.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Perkawinan $perkawinan)
    {
        return view('pages.perkawinan.edit', compact('perkawinan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Perkawinan $perkawinan)
    {
        //buat validasi
        $validatedData = $request->validate([
            'status' => 'required|max:100',
        ]);
        //update data
        $perkawinan->update($validatedData);

        //redirect ke index pendidikan
        return redirect()->route('perkawinan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perkawinan $perkawinan)
    {
        $perkawinan->delete();
        return redirect()->route('perkawinan.index');
    }
}
