<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>All Users</title>
</head>
<body>
    
  

<h2 class="text-center my-2">All Users List</h2>
<div class="container">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif
<button class="btn btn-primary btn-lg my-1" data-toggle="modal" data-target="#addUserModal">Add User</button>
    <table class="table table-bordered table-striped table-hover text-center">
        <thead class="thead-dark">
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>City</th>
                <th>Action</th>
                {{-- <th>Delete</th> --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $id => $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email ?? 'N/A' }}</td>
                <td>{{ $user->age }}</td>
                <td>{{ $user->city }}</td>
                <td><a href="{{route('view.users',$user->id)}}" class="btn btn-primary btn-sm mx-2">View</a>
                    <a href="{{route('delete.users',$user->id)}}" class="btn btn-danger btn-sm mx-2">Delete</a>
                    <a href="#" class="btn btn-warning btn-sm mx-2" data-toggle="modal" data-target="#editUserModal{{ $user->id }}">Update</a>
                </td>
            </tr>
            
            <!-- Edit User Modal -->
            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
              <div class="modal-dialog">
                <form action="{{ route('update.users', $user->id) }}" method="POST">
                  @csrf
                  @method('POST') {{-- or PUT if your route uses PUT --}}
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Edit User</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">

                      <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                      </div>

                      <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                      </div>

                      <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" class="form-control" value="{{ $user->age }}" required>
                      </div>

                      <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" value="{{ $user->city }}" required>
                      </div>

                    </div>
                    <div class="modal-footer">
                      <button type="submit" class="btn btn-success">Update</button>
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            @endforeach

          </tbody>
        </table>
        <div>{{$data->links()}}</div>

    <!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('add.users') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
          </div>

          <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" class="form-control" required>
          </div>

          <div class="form-group">
            <label>City</label>
            <input type="text" name="city" class="form-control" required>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

</div>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


