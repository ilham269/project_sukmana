@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> add data telepon</div>

                <div class="card-body">
                    <form action="{{ route('telepon.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title">
                            @error('title')
                            <small style="color:red,">{{ $message }}</small>
                            @enderror
                        </div>
                       <div class="form-grup">
                            <label>id_pengguna</label>
                            <select name="id_pengguna" class="form-control">
                                @foreach($datapengguna as $pengguna)
                                <option value="{{ $pengguna->id }}">{{ $pengguna->nama }}</option>
                                @endforeach
                            </select>
                       </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">cover</label>
                            <input type="file" class="form-control" id="cover" name="cover">
                            <!-- @error('cover')
                            <small style="color:red;">{{ $message }}</small>
                            @enderror -->
                        </div>
                        <button type="submit" class="btn btn-success">Tambahkan</button>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection