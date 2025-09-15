<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4 class="mb-0">Profile</h4>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $user->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
                <p><strong>Age:</strong> {{ $user->age ?? 'N/A' }}</p>

                <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Back</a>
            </div>
        </div>
    </div>

</body>
</html>
