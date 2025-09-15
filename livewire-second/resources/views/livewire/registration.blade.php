<div class="p-4 border rounded bg-light">

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h3 class="mb-4">Registration Form</h3>

    
    <form wire:submit.prevent="submit">
        {{-- Name --}}
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Enter Name"
                wire:model="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter Email"
                wire:model="email">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Files (multiple) --}}
        <div class="mb-3">
            <label class="form-label">Upload Files (you can select many)</label>
            <input type="file" class="form-control @error('files.*') is-invalid @enderror" wire:model="files"
                multiple>
            {{-- per-file validation errors --}}
            @error('files')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
            @error('files.*')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- Basic upload feedback --}}
        <div wire:loading wire:target="files" class="mb-3">
            <div class="small text-muted">Uploading… please wait   </div>
        </div>

        {{-- Show selected file names before submit (optional) --}}
        @if ($files)
            <ul class="list-group mb-3">
                @foreach ($files as $f)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <img src="{{ $f->temporaryUrl() }}" alt="preview" class="img-thumbnail me-2" width="80"
                                height="80">
                            <span>{{ $f->getClientOriginalName() }}</span>
                        </div>
                        <span class="badge bg-secondary">
                            {{ number_format($f->getSize() / 1024, 1) }} KB
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif


        {{-- Submit Button --}}
        <button type="submit" class="btn btn-primary">Save</button>
        <div wire:loading wire:target="submit"> <img
                src="https://www.wpfaster.org/wp-content/uploads/2013/06/loading-gif.gif" alt="" width="30">
            Saving data... </div>
    </form>
</div>
