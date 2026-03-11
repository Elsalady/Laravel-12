<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>WELCOME - {{ $profile->nama }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; background: #4f46e5; display: flex; align-items: center; justify-content: center; height: 100vh; color: white; position: relative; overflow: hidden; }
        .hero { text-align: center; }
        h1 { font-size: 4rem; margin: 0; font-weight: 800; letter-spacing: -1px; }
        p { opacity: 0.9; font-size: 1.1rem; }
        .btn-container { display: flex; gap: 15px; justify-content: center; margin-top: 2.5rem; }
        .btn { display: inline-block; padding: 14px 32px; background: white; color: #4f46e5; text-decoration: none; border-radius: 50px; font-weight: bold; transition: 0.3s; font-size: 0.95rem; }
        .btn:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
        .btn-outline { background: transparent; border: 2px solid white; color: white; }
        .btn-outline:hover { background: white; color: #4f46e5; }
        .footer-name { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase; opacity: 0.6; font-weight: 700; }
    </style>
</head>
<body>
    <div class="hero">
        <h1>Haii, I'm {{ explode(' ', $profile->nama)[0] }}!</h1>
        <p>Selamat datang di project Laravel pertama saya.</p>
        <div class="btn-container">
            <a href="/about" class="btn">Kenalan lebih dekat yuk! →</a>
            <a href="/contact" class="btn btn-outline">Hubungi Saya →</a>
        </div>
    </div>
    <div class="footer-name">By {{ $profile->nama }}</div>
</body>
</html>