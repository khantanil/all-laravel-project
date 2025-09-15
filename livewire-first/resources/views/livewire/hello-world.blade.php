<div>
    <h2 class="text-xl font-semibold mb-2">Hello, {{ $name }}!</h2>

    <input type="text" wire:model.live="name" class="border rounded px-3 py-2" placeholder="Type your name">
    <h2>{{$name}}</h2>
</div>
