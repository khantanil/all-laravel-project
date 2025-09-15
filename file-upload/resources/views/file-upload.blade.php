<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
</head>

<body>


    <div class="container">
        <div class="row my-3">
            <div class="col-12">
                <h1 class="text-center">File Upload </h1>
            </div>
        </div>

        <form action="{{ route('users.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-12">
                    <input type="file" name="file" class="form-control" id="file"
                        accept=".jpg, .jpeg, .png, .gif, .pdf">
                    @error('file')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary mt-3">Upload</button>
                </div>
            </div>
        </form>

        <div class="row">
            <div class="col-6">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>



        <div class="row mt-4">
            @foreach ($users as $user)
                <div class="col-2">

                    {{-- This is logic to display the file --}}
                    <img class="img-fluid img-thumbnail" src="{{ asset('/storage/' . $user->file_name) }}"
                        alt="" height="300px" width="300px">

                    {{-- This is the logic to delete the file and update the file --}}
                    <div class="d-flex gap-2 mt-2">
                        <form action="{{ route('users.destroy', $user->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this file?')">Delete</button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
