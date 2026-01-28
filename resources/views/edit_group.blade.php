<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>fffff</title>
</head>
<body>
    <a href="/groups"><--- Back</a>
    @if($errors->any())
    <p style="color:red">{{ $errors->first() }} </p>
    @endif
    <form action="/edit_group/{{$group->id}}" method="POST">
        @csrf
        <input type="text" name="name" id="" value="{{$group->name}}">
        <input type="text" name="description" id="" value="{{$group->description}}">
        <button>Edit Group</button>
    </form>
</body>
</html>