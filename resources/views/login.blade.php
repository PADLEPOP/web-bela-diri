<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
@include('navbar')
    <div class="form-container">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <h2>Login</h2>
            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit">Login</button>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="register-link">Register</a>
            @endif
        </form>
        <div class="admin-login">
            <a href="{{ route('admin.login') }}">Login as Admin</a>
        </div>
    </div>
</body>
</html>
