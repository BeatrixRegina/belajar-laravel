<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    @if($errors->any())
    @foreach ($errors->all() as $error)
        <p>{{$error}}</p>
    @endforeach
    @endif
    <form action="{{route('store')}}" method="post">
        @csrf <!-- securuty dari laravel buat mastiin data yang masuk itu aman -->
        <input type="text" name="name" placeholder="name"> <!-- buat kolom input -->
        <input type="number" name="score" placeholder="score">
        <button type="submit">Add</button>
    </form>
</body>
</html>