<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>
<body>
    <h1>Log in</h1>
    <form action="/login" method="post">
        @csrf
        <label for="password">Password:</label>
        <input type="password" id="password" name="password"/>
        @if ($errors->has('password'))
            <p>{{ $errors->first('password') }}</p>
        @endif
        <button type="submit">Login</button>
    </form>
</body>
</html>
