<h1>User Login</h1>
<form action="user-data" method="POST">

    @csrf
    <input type="username" id="username" name="username" placeholder="Enter your username">
    <br><br>
    <input type="password" id="password" name="password" placeholder="Enter your password">
    <br><br>
    <button type="submit">Login</button>
</form>
