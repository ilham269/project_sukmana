@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> add data post</div>

                <div class="card-body">
                    <div class="mb-3">
                            <label for="title" class="form-label">nama nama lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ $biodata->nama_lengkap }}" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="title" class="form-label">jenis kelamin</label>
                            <input type="text" class="form-control" id="title" name="jenis_kelamin" value="{{ $biodata->jenis_kelamin }}" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="title" class="form-label">tanggal lahir</label>
                            <input type="text" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ $biodata->tanggal_lahir }}" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="title" class="form-label">tempat lahir</label>
                            <input type="text" class="form-control" id="title" name="tempat lahir" value="{{ $biodata->tempat_lahir }}" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="title" class="form-label">agama</label>
                            <input type="text" class="form-control" id="agama" name="agama" value="{{ $biodata->agama }}" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="title" class="form-label">alamat</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $biodata->alamat }}" disabled>
                        </div>
                    
                        <div class="mb-3">
                            <label for="title" class="form-label">No_hp</label>
                            <input type="text" class="form-control" id="title" name="no_hp" value="{{ $biodata->no_hp }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">email</label>
                            <input type="text" class="form-control" id="title" name="email" value="{{ $biodata->email }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">cover</label> 
                        </div>
                        <div class="mb-3">
                            <img src="{{ asset('/images/biodata/' . $biodata->cover) }}" width="100">
                        </div>
                        <a href="{{ route('biodata.index') }}" class="btn btn-success">back</a>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection