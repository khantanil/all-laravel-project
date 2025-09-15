@extends('layout.app')
@section('title', 'Add Tag - CRM | Materialize')


@section('content')
    <div class="container">
        <h4>Add New Tag</h4>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('tags.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" >
                
            </div>
            <button class="btn btn-success">Save</button>
            <a href="{{ route('tags.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
