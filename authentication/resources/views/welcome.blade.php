<!DOCTYPE html>
<html>
<head>
    <title>Laravel Authentication</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <div class="text-center">
        <h1 class="mb-4">Laravel Authentication</h1>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('register')}}" class="btn btn-primary">Register</a>
            <a href="{{ route('login')}}" class="btn btn-primary">Login</a>
        </div>
    </div>

</body>
</html>
