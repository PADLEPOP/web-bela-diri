<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lentera Pejuang</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Smooch&display=swap" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@500&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
  <a class="navbar-brand" href="#">Lentera Pejuang</a>
  <ul class="navbar-nav">
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('class') }}">Kelas</a></li>
    <li><a href="{{ route('about_us') }}">Tentang Kami</a></li>
    <li><a href="{{ route('login') }}">Login/Register</a></li>
    <li><a href="{{ route('profile') }}">Profile</a></li>
  </ul>
</nav>

</body>
</html>
