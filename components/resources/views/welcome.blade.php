{{-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Components</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<h2>Alert component example</h2>

    @php
        $message = "This is testing alert passed through dynamic data...."
    @endphp

    <x-alert type="success" message="{{$message }}"/>

    <x-alert type="success" :message="$message "/>
    <x-alert type="danger" message="This is error message"/>
    <x-alert type="info" message=" This is info message"/>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html> --}}


<x-app-layout title="Welcome Page">
    <h1 class="text-2xl font-bold mb-4">Latest Posts</h1>

    <x-card title="Laravel Basics">
        Laravel makes web development simple and elegant.
        <x-slot name="footer">
            <x-button>Read More</x-button>
        </x-slot>
    </x-card>

    <x-card title="Blade Components">
        Blade components help you reuse UI easily.
        <x-slot name="footer">
            <x-button class="bg-green-500">Explore</x-button>
        </x-slot>
    </x-card>
</x-app-layout>
