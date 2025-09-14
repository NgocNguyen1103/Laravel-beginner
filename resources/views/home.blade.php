<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body>
    <h1>Home</h1>
    <a href="{{ route("testpage") }}">TestPage</a>

    <form action="{{route('formsubmitted')}}" method="post">
        @csrf
        <label for="fullname">Fullname: </label>
        <input type="text" id="fullname" name="fullname" placeholder="Fullname" required><br>
        <label for="email">Email: </label>
        <input type="text" id="email" name="email" placeholder="email" required><br>
        <button>Submit</button>
    </form>
</body>

</html>