<h2>User Detail</h2>

@foreach ($data as $id => $user )
    <h3>Name : {{$user->name}}</h3>
    <h3>Email : {{$user->email ?? 'N/A'}}</h3>
    <h3>Age : {{$user->age}}</h3>
    <h3>City : {{$user->city}}</h3>
@endforeach