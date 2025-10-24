<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\biodata;
use App\Models\Post;
use Illuminate\Support\Facades\File;
class biodatacontroller extends Controller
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
        $biodata = biodata::all();
        return view('biodata.index', compact('biodata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('biodata.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
                'nama_lengkap' => 'required|string|max:255',
                'jenis_kelamin' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'tempat_lahir' => 'required|string|max:255',
                'agama' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'no_hp' => 'required|string|max:15',
                'email' => 'required|email|max:255|unique:biodatas,email',

            ],
            [
                'nama_lengkap.required' => 'tidak boleh kosong',
                'jenis_kelamin.required' => 'tidak boleh kosong',
                'tanggal_lahir.required' => 'tidak boleh kosong',
                'tempat_lahir.required' => 'tidak boleh kosong',
                'agama.required' => 'tidak boleh kosong',
                'alamat.required' => 'tidak boleh kosong',
                'no_hp.required' => 'tidak boleh kosong',
                'email.required' => 'tidak boleh kosong',
                'email.unique' => 'email sudah terdaftar',
                'cover.required' => 'isi foto nya',

            ]);
        
        $biodata           = new biodata;
        $biodata->nama_lengkap       = $request->nama_lengkap;
        $biodata->jenis_kelamin       = $request->jenis_kelamin;
        $biodata->tanggal_lahir       = $request->tanggal_lahir;
        $biodata->tempat_lahir       = $request->tempat_lahir;
        $biodata->agama              = $request->agama;
        $biodata->alamat          = $request->alamat;
        $biodata->no_hp     = $request->no_hp;
        $biodata->email    = $request->email;
        
        if ($request->hasFile('cover')) {
            $img  = $request->file('cover');
            $name = rand(1000,9999) . $img->getClientOriginalName();
            $img->move('images/biodata', $name);
            $biodata->cover = $name;
        }
        $biodata->save();
   
        

        session()->flash('success', 'data berhasil di simpan');
        return redirect()->route('biodata.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $biodata = biodata::findOrFail($id);
        return view('biodata.show', compact('biodata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $biodata = biodata::findOrFail($id);
        return view('biodata.edit', compact('biodata'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate([
                'nama_lengkap' => 'required|string|max:255',
                'jenis_kelamin' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'tempat_lahir' => 'required|string|max:255',
                'agama' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'no_hp' => 'required|string|max:15',
                'email' => 'required|email|max:255|unique:biodatas,email',

            ],
            [
                'nama_lengkap.required' => 'tidak boleh kosong',
                'jenis_kelamin.required' => 'tidak boleh kosong',
                'tanggal_lahir.required' => 'tidak boleh kosong',
                'tempat_lahir.required' => 'tidak boleh kosong',
                'agama.required' => 'tidak boleh kosong',
                'alamat.required' => 'tidak boleh kosong',
                'no_hp.required' => 'tidak boleh kosong',
                'email.required' => 'tidak boleh kosong',
                'email.unique' => 'email sudah terdaftar',

            ]);


        $biodata           = biodata::findOrFail($id);
        $biodata->nama_lengkap       = $request->nama_lengkap;
        $biodata->jenis_kelamin       = $request->jenis_kelamin;
        $biodata->tanggal_lahir       = $request->tanggal_lahir;
        $biodata->tempat_lahir       = $request->tempat_lahir;
        $biodata->agama              = $request->agama;
        $biodata->alamat          = $request->alamat;   
        $biodata->no_hp     = $request->no_hp;
        $biodata->email    = $request->email;
        $biodata->cover    = $request->cover;
        
       if ($request->hasFile('cover')) {
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/biodata', $name);
            $biodata->cover = $name;
        }
        $biodata->save();

        session()->flash('success', 'data berhasil di update');
        return redirect()->route('biodata.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
       $biodata = biodata::findOrFail($id);
       $biodata->delete();
       return redirect()->route('biodata.index')->with('success', 'data berhasil di hapus');
   
    }
}
