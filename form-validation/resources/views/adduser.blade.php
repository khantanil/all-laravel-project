<!DOCTYPE html>
<html>
<head>
    <title>Add New User</title>
    <!-- Bootstrap CDN -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h3 class="mb-4 text-center">Add New User</h3>
            {{-- @if ($errors->any())
                <ul class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
                
            @endif --}}
           

            <form method="POST" action="{{route('addUser')}}">
                @csrf
                <div class="form-group mb-3">
                    <label for="name">Name</label>
                    <input type="text" class="form-control @if ($errors->has('name')) is-invalid @endif" name="name" id="name" value="{{ old('name') }}">
                      @if ($errors->has('name'))
                        <div class="text-danger">{{ $errors->first('name') }}</div>
                      @endif
                </div>

                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" class="form-control @if ($errors->has('email')) is-invalid @endif " name="email" id="email" value="{{ old('email') }}">
                     @if ($errors->has('email'))
                        <div class="text-danger">{{ $errors->first('email') }}</div>
                      @endif
                </div>

                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control @if ($errors->has('password')) is-invalid @endif " name="password" id="password" value="{{ old('password') }}">
                     @if ($errors->has('password'))
                        <div class="text-danger">{{ $errors->first('password') }}</div>
                      @endif
                </div>

                <div class="form-group mb-3">
                    <label for="age">Age</label>
                    <input type="number" class="form-control @if ($errors->has('age')) is-invalid @endif " name="age" id="age" value="{{ old('age') }}">
                     @if ($errors->has('age'))
                        <div class="text-danger">{{ $errors->first('age') }}</div>
                      @endif
                </div>

                <div class="form-group mb-4">
                    <label for="state">State</label>
                     <select name="state" class="form-control @if ($errors->has('state')) is-invalid @endif " id="state">
                        <option value="">Select State</option> 


                        <option value="Gujarat" {{ old('state') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                        <option value="Maharashtra" {{ old('state') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                        <option value="Rajasthan" {{ old('state') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                    </select>
                     @if ($errors->has('state'))
                        <div class="text-danger">{{ $errors->first('state') }}</div>
                      @endif
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>

            </form>
        </div>
    </div>
</div>
</body>
</html>
