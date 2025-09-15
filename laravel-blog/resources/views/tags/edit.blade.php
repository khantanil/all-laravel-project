@extends('layout.app')
@section('title', 'Edit Tag - CRM | Materialize')


@section('content')
    <div class="container">
        <h4>Edit Tag</h4>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('tags.update', $tag->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control mt-1" value="{{ old('name', $tag->name) }}">
            </div>
            <button class="btn btn-success">Edit</button>
            <a href="{{ route('tags.index') }}" class="btn btn-secondary">Back</a>
        </form> 
    </div>
    @endsection