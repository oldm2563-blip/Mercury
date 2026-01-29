<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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
    <div>
    @if($errors->any())
    <p style="color:red">{{ $errors->first() }} </p>
    @endif
    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
    @endif
    <a href="/groups">View Groups</a>
    <a>|</a>
    @if($contacts)
    <a href="/assign">assigning to group</a>
    @endif
    <form style="margin-top: 10px" action="/create_contact" method="POST">
        @csrf
        <input type="text" name='full_name' placeholder="full_name">
        <input type="email" name="email" placeholder="email">
        <input type="number" name="number" placeholder="number">
        <button>Create Contact</button>
    </form>
    <div>
        <h1>Search For Contact</h1>
        <form action="/search" method="POST">
            @csrf
            <input type="text" name="search" id="" placeholder="search">
            <button>Search</button>
        </form>
    </div>
    <h1>Contacts</h1>
    <table>
        <thead>
            <tr>
            <th>Contact Name</th>
            <th>Contact Number</th>
            <th>Contact Email</th>
            <th>Edit</th>
            <th>Delete</th>
            </tr>
        </thead>
        <tbody>
    @forelse($contacts as $contact)
    <tr>
        <td>{{$contact->full_name}}</td>
        <td>{{$contact->number}}</td>
        <td>{{$contact->email}}</td>
        <td><a href="/edit_contact/{{$contact->id}}">Edit</a></td>
        <td><form action="/delete_contact/{{$contact->id}}" method="POST">@csrf <button>Delete</button></form></td>
    </tr>
    @empty
    <h3>No contacts avaible</h3>
    @endforelse
    </tbody>
    </table>
</body>
</html>