<div>
    <h2>Upload Photo</h2>

    @if(session()->has('message'))
        <div style="color: green;">{{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="save" enctype="multipart/form-data">
        @csrf
        <div>
            <input type="file" wire:model="photo">
            @error('photo')
                <div style="color:red; margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="my-3">Upload</button>
    </form>

    <hr>

    <h3 class="my-4">Uploaded Photos</h3>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        @foreach($photos as $p)
            <div style="text-align: center;">
                <img src="{{ asset('storage/' . $p->path) }}" width="100" height="80">
                <div><strong>{{ $p->name }}</strong></div>
            </div>
        @endforeach
    </div>
    
     
</div> 
