<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="/form-post" method="post">
        Name : <input type="text" class="@error('name') is-invalid @enderror" name="name" id="name">
        @error('name')
            {{$message}}
        @enderror
        Email : <input type="text" name="email" id="email">
        @error('email')
            {{$message}}
        @enderror
        <input type="submit">
    </form>
</body>
</html>