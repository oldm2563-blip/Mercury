<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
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