<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @if($errors->any())
    <p style="color:red">{{ $errors->first() }} </p>
    @endif
    <h1>{{$group->name}}</h1>
    <a href="/groups"><--- Back</a>
    @forelse($contacts as $contact)
    <div style="border: 3px solid black">
        <h3>{{$contact->full_name}}</h1>
    </div>
    @empty
    <h3>No contacts in this group</h3>
    @endforelse
</body>
</html>