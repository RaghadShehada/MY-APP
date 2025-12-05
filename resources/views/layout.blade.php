<!DOCTYPE html>
<html>
<head>
    <title>Laravel MVC Demo</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f9f9f9; margin:0; padding:0; }
        nav { background:#4CAF50; padding:15px; text-align:center; }
        nav a { color:white; margin:0 15px; text-decoration:none; font-weight:bold; }
        nav a:hover { text-decoration:underline; }
        .container { width:80%; margin:auto; padding:20px; }
    </style>
</head>
<body>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/features">Features</a>
        <a href="/team">Team</a>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
