<h1>Student Details</h1>
<form action="student" method="POST">
    @csrf
    <input type="hidden" name="_method" value="PUT">
    <label for="name">Name</label>
    <input type="text" id="name" name="name">
    <br><br>
    <label for="email">Email</label>
    <input type="email" id="email" name="email">
    <br><br>
    <label for="batch">Batch</label>
    <input type="text" id="batch" name="batch">
    <br><br>
    <button type="submit">Submit</button>
</form>
