<div>
    <h2>Search User</h2>
    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search User here">
    <h3>Search Result</h3>
    <ul>
        @foreach ($users as $user )
            <li>{{$user->name}}</li>
        @endforeach
    </ul>
</div>
