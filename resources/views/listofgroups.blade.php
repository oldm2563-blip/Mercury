<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list</title>
</head>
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
    <div style="border: 3px solid black">
        <h2>All Groups</h2>
        @forelse($groups as $group)
            <div style="border: 3px solid black; background:gray ">
                <h3>{{$group['name']}} <a href="/view_contacts/{{$group->id}}">View Members of the Group</a> <a href="/edit_group/{{$group->id}}">Edit</a> <form action="/delete_group/{{$group->id}}" method="POST">@csrf<button>Delete</button></form></h3>
                <h4>{{$group['description']}}</h4>
            </div>
        @empty 
        <h3>No Groups Exists</h3>
        @endforelse
    </div>
</body>
</html>