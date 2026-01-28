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

</style>
<body>
    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
    @endif
    @if($errors->any())
    <p style="color:red">{{ $errors->first() }} </p>
    @endif
    <h1>Assign To A Group</h1>
    <a href="/"><--- Back</a>
    <form action="/assign_contact" method="POST">
        @csrf
        <select name="contact_id" id="">
            @foreach ($contacts as $contact)
                <option value="{{$contact->id}}">{{$contact->full_name}}</option>
            @endforeach
        </select>
        <select name="group_id" id="">
            @foreach ($groups as $group)
                <option value="{{$group->id}}">{{$group->name}}</option>
            @endforeach
        </select>
        <button>Assign to group</button>
    </form>
</body>
</html>