@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> add data post</div>

                <div class="card-body">
                    <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="id_pengguna" class="form-label">Id_pengguna</label>
                            <input type="text" class="form-control" id="id_pengguna" name="id_pengguna" value="{{ $pengguna->id_pengguna }}">
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" rows="3" value="{{ $pengguna->nama }}">
                        </div>
                        </div>
                        <button type="submit" class="btn btn-success">save</button>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection