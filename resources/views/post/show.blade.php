@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> show data post</div>

                <div class="card-body">
                    <form action="{{ route('posts.update', $post->id) }}" method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $post->title }}" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="title" class="form-label">content</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $post->content }}" disabled>
                        </div>
                        <!-- <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <input type="text" class="form-control" id="content" name="content"  value="{{ $post->content }}" disabled>
                          <textarea class="form-control" id="content" name="content" rows="3" required></textarea> -->
                        <!-- </div>  -->
                         <div class="mb-3">
                            <img src="{{ asset('/images/post/' . $post->cover) }}" width="100">
                         </div>
                        <a href="{{ route('posts.index') }}" class="btn btn-success">back</a>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection