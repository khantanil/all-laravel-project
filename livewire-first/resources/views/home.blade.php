@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Welcome</h1>

    {{-- We’ll drop our Livewire component here in a minute --}}

    {{-- <livewire:hello-world /> --}}

    {{-- <livewire:counter /> --}}
    
    <livewire:lifecycle-hook />

    
@endsection
