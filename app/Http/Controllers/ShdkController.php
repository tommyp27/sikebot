<?php

namespace App\Http\Controllers;

use App\Models\Shdk;
use Illuminate\Http\Request;

class ShdkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allshdk = Shdk::all();
        return view('pages.shdk.index', compact('allshdk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.shdk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'shdk' => 'required|max:100',
        ]);
        // simpan data
        Shdk::create($validatedData);

        //redirect ke index shdk
        return redirect()->route('shdk.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Shdk $shdk)
    {
        return view('shdk.show', compact('shdk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shdk $shdk)
    {
    
        return view('pages.shdk.edit', compact('shdk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Shdk $shdk)
    {
    
        //buat validasi
        $validatedData = $request->validate([
            'shdk' => 'required|max:100',
        ]);
        //update data
        $shdk->update($validatedData);

        //redirect ke index shdk
        return redirect()->route('shdk.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shdk $shdk)
    {
        $shdk->delete();
        return redirect()->route('shdk.index');
    }
}
