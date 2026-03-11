<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONTACT - {{ $profile->nama }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #4f46e5; --primary-light: #818cf8; --white: #ffffff; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; background: var(--primary); display: flex; align-items: center; justify-content: center; min-height: 100vh; color: var(--white); position: relative; padding: 40px 20px; box-sizing: border-box; }
        .container { max-width: 900px; width: 100%; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; }
        .contact-info-section h1 { font-size: 3.5rem; font-weight: 800; margin: 0; line-height: 1; letter-spacing: -2px; }
        .contact-info-section p { font-size: 1.1rem; opacity: 0.8; margin-top: 20px; line-height: 1.6; }
        .card { background: rgba(255, 255, 255, 0.1); padding: 35px; border-radius: 30px; backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.2); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .info-grid { display: grid; gap: 20px; }
        .info-box { display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(255, 255, 255, 0.05); border-radius: 20px; transition: 0.3s; text-decoration: none; color: inherit; }
        a.info-box:hover { background: rgba(255, 255, 255, 0.15); transform: translateX(10px); }
        .icon { width: 45px; height: 45px; background: var(--white); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-weight: 800; font-size: 1.2rem; }
        .text-content span { display: block; font-size: 0.8rem; opacity: 0.6; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }
        .text-content b { font-size: 1rem; font-weight: 600; }
        .social-links { margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
        .social-btn { text-align: center; padding: 12px; background: rgba(255, 255, 255, 0.1); border-radius: 15px; text-decoration: none; color: white; font-size: 0.85rem; font-weight: 600; border: 1px solid rgba(255, 255, 255, 0.1); transition: 0.3s; }
        .social-btn:hover { background: var(--white); color: var(--primary); transform: scale(1.05); }
        .action-btns { margin-top: 40px; display: flex; gap: 15px; }
        .btn { padding: 16px 30px; border-radius: 50px; font-weight: 700; text-decoration: none; font-size: 1rem; transition: 0.3s; display: inline-block; }
        .btn-white { background: var(--white); color: var(--primary); }
        .btn-outline { background: transparent; border: 2px solid var(--white); color: var(--white); }
        .footer-name { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); font-size: 0.8rem; letter-spacing: 3px; text-transform: uppercase; opacity: 0.5; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container">
        <div class="contact-info-section">
            <h1>Ayo Ngobrol Seru!</h1>
            <p>Halo, saya {{ $profile->nama }}. Saya selalu terbuka untuk diskusi project baru atau sekadar bertukar pikiran tentang Laravel.</p>
            <div class="action-btns">
                <a href="/" class="btn btn-white">← Back To Home</a>
                <a href="https://wa.me/6281515683418" target="_blank" class="btn btn-outline">WhatsApp Me</a>
            </div>
        </div>
        <div class="card">
            <div class="info-grid">
                <a href="mailto:{{ $profile->email }}" class="info-box">
                    <div class="icon">@</div>
                    <div class="text-content">
                        <span>Email Utama</span>
                        <b>{{ $profile->email }}</b>
                    </div>
                </a>
                <div class="info-box">
                    <div class="icon">📍</div>
                    <div class="text-content">
                        <span>Lokasi Saat Ini</span>
                        <b>Lamongan, Jawa Timur</b>
                    </div>
                </div>
                <div class="info-box">
                    <div class="icon">📞</div>
                    <div class="text-content">
                        <span>NRP</span>
                        <b>{{ $profile->nrp }}</b>
                    </div>
                </div>
            </div>
            <div class="social-links">
                <a href="#" class="social-btn">Instagram</a>
                <a href="#" class="social-btn">LinkedIn</a>
                <a href="#" class="social-btn">GitHub</a>
            </div>
        </div>
    </div>
    <div class="footer-name">By {{ $profile->nama }}</div>
</body>
</html>