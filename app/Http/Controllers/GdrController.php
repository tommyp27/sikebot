<?php

namespace App\Http\Controllers;

use App\Models\Gdr;
use id;
use Illuminate\Http\Request;

class GdrController extends Controller
{
    

    public function index()
    {
        $allgdr = Gdr::all();
        return view('pages.gdr.index', compact('allgdr'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.gdr.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'nama_gdr' => 'required',
        ]);
        // simpan data
        Gdr::create($validatedData);

        //redirect ke index gdr
        return redirect()->route('gdr.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Gdr $gdr)
    {
        return view('gdr.show', compact('gdr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gdr $gdr)
    {
    
        return view('pages.gdr.edit', compact('gdr'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gdr $gdr)
    {
    
        //buat validasi
        $validatedData = $request->validate([
            'nama_gdr' => 'required',
        ]);
        //update data
        $gdr->update($validatedData);

        //redirect ke index gdr
        return redirect()->route('gdr.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gdr $gdr)
    {
        $gdr->delete();
        return redirect()->route('gdr.index');
    }

}
