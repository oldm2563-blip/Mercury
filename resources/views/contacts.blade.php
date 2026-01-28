<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div style="border: 3px solid black">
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
    </div>
    @forelse($contacts as $contact)
    <div style="border: 3px solid black">
        <h3>{{$contact->full_name}} <a href="/edit_contact/{{$contact->id}}">Edit</a> <form action="/delete_contact/{{$contact->id}}" method="POST">@csrf <button>Delete</button></form> </h1>
    </div>
    @empty
    <h3>No contacts avaible</h3>
    @endforelse
</body>
</html>