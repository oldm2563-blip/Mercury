<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list</title>
</head>
<style>
    /* Reset / base */
* {
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    background: #f4f6f8;
    margin: 0;
    padding: 20px;
    color: #333;
}

/* Links */
a {
    text-decoration: none;
    color: #2563eb;
    margin-right: 8px;
}

a:hover {
    text-decoration: underline;
}

/* Messages */
.success {
    color: #16a34a;
    margin-bottom: 10px;
}

.error {
    color: #dc2626;
    margin-bottom: 10px;
}

/* Containers */
.container {
    background: #fff;
    border: 1px solid #ddd;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
}

/* Cards (groups, contacts) */
.card {
    background: #f9fafb;
    border: 1px solid #ccc;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 6px;
}

/* Headings */
h1, h2, h3 {
    margin-top: 0;
}

/* Forms */
form {
    margin-top: 10px;
}

input, select {
    padding: 8px;
    margin: 5px 0;
    width: 100%;
    border-radius: 4px;
    border: 1px solid #ccc;
}

button {
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 8px 14px;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 8px;
}

button:hover {
    background: #1e40af;
}

/* Inline form buttons (delete) */
.inline-form {
    display: inline;
}

/* Small spacing helper */
.mt-10 {
    margin-top: 10px;
}

td{
    border: 1px solid black;
    margin: 0;
    padding: 5px;
}
th{
    border: 1px solid black;
    margin: 0;
    padding: 5px;
}

</style>
<body>
    <a href="/"><--- Back</a>
    @if($errors->any())
    <p style="color:red">{{ $errors->first() }} </p>
    @endif
    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
    @endif
    <form action="/create_group" method="POST">
        @csrf
        <input type="text" name="name" id="" placeholder="Name">
        <input type="text" name="description" id="" placeholder="Description...">
        <button>Create Group</button>
    </form>
    <div>
        <h2>All Groups</h2>
        <table>
            <thead>
                <tr>
                    <th>Group Name</th>
                    <th>Group Description</th>
                    <th>View Contacts</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
        @forelse($groups as $group)
            <tr>
                <td>{{$group['name']}}</td>
                <td>{{$group['description']}}</td>
                <td><a href="/view_contacts/{{$group->id}}">View</a></td>
                <td><a href="/edit_group/{{$group->id}}">Edit</a></td>
                <td><form action="/delete_group/{{$group->id}}" method="POST">@csrf<button>Delete</button></form></td>
            </tr>
        @empty 
        <h3>No Groups Exists</h3>
        @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>