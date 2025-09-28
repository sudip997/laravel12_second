<h1>User</h1>
{{ print_r($data) }}
<ul>
    <li>ID: {{ $data->id }}</li>
    <li>Name: {{ $data->name }}</li>
    <li>Username: {{ $data->username }}</li>
    <li>Email: {{ $data->email }}</li>
    <li>Company: {{ $data->company->name }}</li>
</ul>
