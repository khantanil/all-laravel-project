<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'My-App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Livewire styles --}}
    @livewireStyles
</head>

<body>
    <main class="max-w-3xl mx-auto p-6">
        @yield('content')
    </main>

    {{-- Livewire scripts --}}
    @livewireScripts
</body>

</html>
