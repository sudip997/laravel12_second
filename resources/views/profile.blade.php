<h1>User Profile</h1>

@if(session()->has('user'))
<p>Welcome, {{ session('user') }} <a href="logout">Logout</a></p>
<p>Your all data:</p>
<ul>
    @foreach(session('allData') as $key => $value)
    <li>{{ $key }}: {{ $value }}</li>
    @endforeach
</ul>
@else
<p>Please log in to view your profile. <a href="login">Login</a></p>
@endif
