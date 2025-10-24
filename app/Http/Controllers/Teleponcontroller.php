<?php

namespace App\Http\Controllers;
use App\Models\telepon;
use App\Models\pengguna;
use Illuminate\Http\Request;

class Teleponcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datatelpon = telepon::all();
        return view('telepon.index', compact('datatelpon'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $datapengguna = telepon::all();
        return view('telepon.create', compact('datapengguna'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
