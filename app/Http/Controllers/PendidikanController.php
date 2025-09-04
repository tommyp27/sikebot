<?php

namespace App\Http\Controllers;

use App\Models\Pendidikan;
use Illuminate\Http\Request;

class PendidikanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allpendidikan = Pendidikan::all();
        return view('pages.pendidikan.index', compact('allpendidikan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('pages.pendidikan.create');
    

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'pendidikan' => 'required|max:100',
        ]);
        // simpan data
        Pendidikan::create($validatedData);

        //redirect ke index pendidikan
        return redirect()->route('pendidikan.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Pendidikan $pendidikan)
    {
        return view('pendidikan.show', compact('pendidikan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pendidikan $pendidikan)
    {
    
        return view('pages.pendidikan.edit', compact('pendidikan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pendidikan $pendidikan)
    {
    
        //buat validasi
        $validatedData = $request->validate([
            'pendidikan' => 'required|max:100',
        ]);
        //update data
        $pendidikan->update($validatedData);

        //redirect ke index pendidikan
        return redirect()->route('pendidikan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pendidikan $pendidikan)
    {
        $pendidikan->delete();
        return redirect()->route('pendidikan.index');
    }
}
