@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">nomor telepon</div>
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show " role="alert">
          {{ session('success') }}

          <button type="button" class="btn-close" nmr-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <table class="table">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">nomor</th>
     
              <th scope="col">Action</th>


            </tr>
          </thead>
          <tbody>
            @foreach($datatelepon as $nmr)
            <tr>
              <th scope="row">{{ $loop->iteration }}</th>
              <td>{{ $nmr->title }}</td>
              <td>{{ $nmr->content }}</td>
              <th><img src="{{ asset('/images/telepon/' . $nmr->cover) }}" width="100"></th>

              <td><a href="{{ route('telepons.edit', $nmr->id) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('telepons.show', $nmr->id) }}" class="btn btn-warning"> show</a>
                <form action="{{ route('telepons.destroy', $nmr->id) }}" method="telepon" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger" onclick="return confirm('Aslina rek di hapus eta teh lur?')">Delete</button>
                </form>

              </td>
            </tr>
            @endforeach
          </tbody>
        </table>

        <a href="{{ route('telepons.create')}}" class="btn btn-success">tambah nmrbase</a>


        <div class="card-body">
        </div>
      </div>
    </div>
  </div>
</div>
@endsection