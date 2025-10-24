@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> add data post</div>

                <div class="card-body">
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title">
                            @error('title')
                            <small style="color:red,">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <input type="text" class="form-control" id="content" name="content" rows="3">
                            @error('content')
                            <small style="color: red;">{{ $message }}</small>
                            @enderror
                            <!-- <textarea class="form-control" id="content" name="content" rows="3" ></textarea> -->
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