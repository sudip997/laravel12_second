<h1>Add User</h1>
@if(session()->has('message'))
<p style="color:green">{{ session('message') }}</p>
@endif
{{ session()->reflash() }}
<form action="add-user" method="post">
    @csrf
    <input type="text" name="username" placeholder="Enter Username">
    <br><br>
    <input type="text" name="email" placeholder="Enter Email">
    <br><br>
    <input type="text" name="phone" placeholder="Enter Phone">
    <br><br>
    <button type="submit">Add User</button>
</form>
