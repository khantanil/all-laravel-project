<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <div class="container mt-5">
        <h2 class="mb-4">Welcome, {{ auth()->user()->name ?? 'User' }}</h2>

        <div class="mb-3">

            {{-- @if (Gate::allows('isAdmin'))
                <a href="#" class="btn btn-success">Admin Panel</a>
            @endif --}}

            @can('isAdmin')
                <a href="#" class="btn btn-success">Admin Panel</a>
            @endcan

            <a href="{{ route('profile.show') }}" class="btn btn-primary">Profile</a>
            <a href="{{ route('post.show') }}" class="btn btn-warning text-white">Post</a>
        </div>

        <form action="{{ route('logout') }}" method="GET">
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

</body>
</html>
