<h1>Upload File</h1>
<form action="/upload" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
</form>

<br><br>
@if(isset($filename))
<h2>Uploaded File:</h2>
<img src="{{ asset('storage/images/' . $filename) }}" alt="Uploaded File" style="max-width: 300px;">
@endif
