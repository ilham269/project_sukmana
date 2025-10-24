@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📋 Data Biodata</h5>    
                
                </div>

                <div class="card-body">
                    <form action="{{ route('biodata.update', $biodata->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ $biodata->nama_lengkap }}">
                            @error('nama_lengkap')
                                <small style="color:red;">{{ $message }}</small>
                            @enderror
                        </div>

                         <div class="form-group mb-3">
                            <label for="jenis_kelamin">Jenis Kelamin</label><br>
                           <input type="radio" value="laki-laki" name="jenis_kelamin">laki-laki
                           <input type="radio" value="perempuan" name="jenis_kelamin">perempuan
                            @error('jenis_kelamin')
                                <small style="color:red;">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ $biodata->tanggal_lahir }}">
                            @error('tanggal_lahir')
                                <small style="color:red;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ $biodata->tempat_lahir }}">
                            @error('tempat_lahir')
                                <small style="color:red;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="agama">Agama</label>
                             <select name="agama" id="agama" class="form-control" >
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                            
                            @error('agama')
                                <small style="color:red;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="" class="form-control">{{ $biodata->alamat }}</textarea>
                            @error('alamat')
                                <small style="color:red;">{{ $message }}</small>
                                @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ $biodata->no_hp }}">
                            @error('no_hp')
                                <small style="color:red;">{{ $message }}</small>    
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $biodata->email }}">
                            @error('email')
                            <small style="color: red;">{{ $message }}</small>
                            @enderror
                        </div>
                         <div class="form-group mb-3">
                            <label for="cover">cover</label>
                            <input type="file" name="cover" id="cover" class="form-control">
                            @error('cover')
                                <small style="color:red;">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- <img src="{{ asset('/images/biodata/' . $biodata->cover) }}" width="100"> -->

                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a href="{{ route('biodata.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
