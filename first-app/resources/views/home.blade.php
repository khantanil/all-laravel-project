@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h2>Welcome to the Home Page</h2>
    <p>This is content specific to the home page.</p>
@endsection

@push('scripts')
    <script src="/bootstrap.js"></script>
    <script src="/vue.js"></script>
    <script src="/angular.js"></script> 
@endpush

@push('scripts')
    <script src="/react.js"></script>
@endpush
                        

{{-- Here by section we can't add multiple section with same name but we can use push and stack to add multiple scripts or styles. --}}
                      