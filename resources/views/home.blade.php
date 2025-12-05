<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <style>
        body { font-family: Arial; background: #f0f8ff; text-align: center; }
        h1 { color: #4CAF50; }
        nav a { margin: 10px; text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: #4CAF50; }
    </style>
</head>
<body>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/features">Features</a>
        <a href="/team">Team</a>
    </nav>
    <h1>{{ $title }}</h1>
</body>
</html>
