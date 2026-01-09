<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
</head>
<body>
    <h2>Test Login</h2>

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="/test-login">
        @csrf
        <input type="email" name="email" placeholder="email" required><br><br>
        <input type="password" name="password" placeholder="password" required><br><br>
        <button type="submit">LOGIN</button>
    </form>
</body>
</html>
