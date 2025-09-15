<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
</head>
<body>

    <h1>Users</h1>

    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    <ul>
        @foreach ($users as $user)
            <li>{{ $user->first_name }} {{ $user->last_name }} - {{ $user->email }}</li> <!-- Accessor will fix formatting -->
        @endforeach
    </ul>

    <h2>Create New User</h2>
    <form action="{{ route('users.create') }}" method="POST">
        @csrf
        <label for="first_name">First Name:</label>
        <input type="text" name="first_name" required><br>

        <label for="last_name">Last Name:</label>
        <input type="text" name="last_name" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" required><br>

        <button type="submit">Create</button>
    </form>

</body>
</html>
