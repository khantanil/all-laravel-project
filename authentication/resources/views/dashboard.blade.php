<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

    <div class="text-center">
        <h1 class="mb-4">Welcome, {{ Auth::user()->name}}</h1>

        <div class="d-flex justify-content-center gap-3">
            <a href="" class="btn btn-primary">Go to Inner Page</a>
            <a href="{{ route('logout')}}" class="btn btn-danger">Logout</a>
        </div>
    </div>

</body>
</html>
