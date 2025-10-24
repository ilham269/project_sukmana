<?php

namespace App\Http\Controllers;

use App\Models\pengguna;
use Illuminate\Http\Request;


class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
       public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
   {
        $pengguna = pengguna::all();

        return view('pengguna.index', compact('pengguna'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengguna.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $pengguna = new pengguna;
        $pengguna->id_pengguna    = $request->id_pengguna;
        $pengguna->nama    = $request->nama;
        $pengguna->save();

        session()->flash('success', 'data berhasil di simpan');
        return redirect()->route('pengguna.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(pengguna $pengguna)
    {
          $penggunas = pengguna::findOrFail($pengguna->id);
        return view('pengguna.show', compact('pengguna'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(pengguna $pengguna)
    {
        $pengguna = pengguna::findOrFail($pengguna->id);
        return view('pengguna.edit', compact('pengguna'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, pengguna $pengguna)
    {
        $pengguna->id_pengguna = $request->id_pengguna;
        $pengguna->nama = $request->nama;
        $pengguna->save();

        session()->flash('success', 'data berhasil di update');
        return redirect()->route('pengguna.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(pengguna $pengguna)
    {
        $penggunas = pengguna::findOrFail($pengguna->id);
        $penggunas->delete();

        return redirect()->route('pengguna.index')->with('success', 'data berhasil di hapus');
    }
}
