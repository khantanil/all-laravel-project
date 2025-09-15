<div class="bg-white p-4 rounded shadow mb-4">
    <h2 class="text-lg font-semibold mb-2">{{ $title }}</h2>
    <p class="text-gray-600">{{ $slot }}</p>
    <div class="mt-3">
        {{ $footer ?? '' }}
    </div>
</div>
