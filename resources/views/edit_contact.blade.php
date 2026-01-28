<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <a href="/"><--- Back</a>
    @if($errors->any())
    <p style="color:red">{{ $errors->first() }} </p>
    @endif
    <form action="/editing_contact/{{$contact->id}}" method="POST">
        @csrf
        <input type="text" name="full_name" value="{{$contact->full_name}}">
        <input type="text" name="email" value="{{$contact->email}}">
        <input type="text" name="number" value="{{$contact->number}}">
        <button>Edit</button>
    </form>
    
</body>
</html>