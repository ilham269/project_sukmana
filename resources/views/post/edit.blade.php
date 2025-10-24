@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> add data post</div>

                <div class="card-body">
                    <form action="{{ route('posts.update', $posts->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $posts->title }}">
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <input type="text" class="form-control" name="content" rows="3" value="{{ $posts->content }}">
                            <!-- <textarea class="form-control" id="content" name="content" rows="3" required></textarea> -->
                        </div>
                        <div class="mb-3">
                            <input type="file" name="cover" id="cover" class="form-control" >
                            @

                        </div>
                        <button type="submit" class="btn btn-success">save</button>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection