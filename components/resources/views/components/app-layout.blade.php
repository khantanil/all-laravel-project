<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'My Blog' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <x-navbar />  <!-- include navbar component -->

    <main class="container mx-auto p-6">
        {{ $slot }} <!-- page content will be injected here -->
    </main>
</body>
</html>
