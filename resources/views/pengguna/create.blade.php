@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> add data pengguna</div>

                <div class="card-body">
                    <form action="{{ route('pengguna.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="id_pengguna" class="form-label">Id_pengguna</label>
                            <input type="text" class="form-control" id="id_pengguna" name="id_pengguna">
                            @error('id_pengguna')
                            <small style="color:red,">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" rows="3">
                            @error('nama')
                            <small style="color: red;">{{ $message }}</small>
                            @enderror
                            <!-- <textarea class="form-control" id="content" name="content" rows="3" ></textarea> -->
                        </div>
                        <button type="submit" class="btn btn-success">Tambahkan</button>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection