<?php

namespace App\Http\Controllers;

use App\Models\Rt;
use App\Models\Rw;
use id;
use Illuminate\Http\Request;

class RtController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
       $allrt = Rt::all();
        return view('pages.rt.index', compact('allrt'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $rt = Rt::all();
        $rw = Rw::all();
        return view('pages.rt.create',compact('rt', 'rw'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi
        $validatedData = $request->validate([
            'nama' => 'required|max:100',
            'rw_id' => 'required',
            'nama_rt' => 'required',           
            'periode' => 'required',
        ]);
        // simpan data
        Rt::create($validatedData);

        //redirect ke index rt
        return redirect()->route('rt.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Rt $rt)
    {
        return view('rt.show', compact('rt'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
      
        $rw = Rw::all();
        $rt = Rt::with('rw')->findOrFail($id);
        return view('pages.rt.edit', compact('rt','rw'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rt $rt)
    {
    
        //buat validasi
        $validatedData = $request->validate([
            'nama' => 'required|max:100',
            'rw_id' => 'required',
            'nama_rt' => 'required',            
            'periode' => 'required',
        ]);
        //update data
        $rt->update($validatedData);

        //redirect ke index rt
        return redirect()->route('rt.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rt $rt)
    {
        $rt->delete();
        return redirect()->route('rt.index');
    }
}
