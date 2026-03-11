<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>About Me - {{ $profile->nama }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #4f46e5; --secondary: #818cf8; --dark: #1e1b4b; --bg-dark: #3730a3; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; background: linear-gradient(135deg, var(--bg-dark) 0%, var(--primary) 50%, var(--secondary) 100%); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; position: relative; overflow-x: hidden; }
        .container { display: flex; width: 100%; max-width: 950px; background: rgba(255, 255, 255, 0.95); border-radius: 30px; overflow: hidden; box-shadow: 0 40px 100px rgba(0, 0, 0, 0.3); position: relative; z-index: 1; backdrop-filter: blur(10px); }
        .sidebar { background: linear-gradient(135deg, var(--primary), var(--secondary)); width: 35%; padding: 60px 30px; color: white; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .profile-img { width: 160px; height: 160px; border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; border: 5px solid rgba(255,255,255,0.3); object-fit: cover; margin-bottom: 25px; background: #fff; box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
        .sidebar h2 { margin: 10px 0 5px; font-size: 1.5rem; font-weight: 800; line-height: 1.2; }
        .sidebar p { opacity: 0.9; font-size: 0.8rem; font-weight: 300; text-transform: uppercase; letter-spacing: 2px; }
        .content { width: 65%; padding: 50px 60px; position: relative; background: #fff; }
        .back-btn { position: absolute; top: 30px; right: 40px; color: var(--primary); text-decoration: none; font-weight: 600; font-size: 0.85rem; transition: 0.3s; }
        .section-title { color: var(--dark); font-size: 1.6rem; margin-bottom: 25px; border-bottom: 2px solid #f0f2ff; padding-bottom: 10px; display: inline-block; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .info-box { display: flex; flex-direction: column; }
        .info-box label { font-weight: 700; color: var(--secondary); font-size: 0.7rem; text-transform: uppercase; margin-bottom: 3px; }
        .info-box span { color: var(--dark); font-size: 0.95rem; font-weight: 500; }
        .description-section { background: #f8faff; padding: 25px; border-radius: 20px; border-left: 5px solid var(--primary); }
        .description-section h4 { margin: 0 0 10px 0; color: var(--dark); font-size: 1.1rem; }
        .description-section p { margin: 0; color: #555; font-size: 0.9rem; line-height: 1.6; text-align: justify; }
        .badge-container { margin-top: 15px; display: flex; flex-wrap: wrap; gap: 8px; }
        .badge { background: var(--primary); color: white; padding: 4px 12px; border-radius: 6px; font-size: 0.7rem; font-weight: 600; }
        @media (max-width: 850px) { .container { flex-direction: column; } .sidebar, .content { width: 100%; } .info-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <img src="{{ asset('img/' . $profile->foto) }}" alt="{{ $profile->nama }}" class="profile-img">
            <h2>{!! str_replace(' ', '<br>', strtoupper($profile->nama)) !!}</h2>
            <p>IT Student @ PENS</p>
        </div>
        <div class="content">
            <a href="/" class="back-btn">← Back To Home</a>
            <h3 class="section-title">Detail <b>Profil</b></h3>
            <div class="info-grid">
                <div class="info-box">
                    <label>NRP</label>
                    <span>{{ $profile->nrp }}</span>
                </div>
                <div class="info-box">
                    <label>Jurusan</label>
                    <span>{{ $profile->jurusan }}</span>
                </div>
                <div class="info-box" style="grid-column: span 2;">
                    <label>Email Student</label>
                    <span>{{ $profile->email }}</span>
                </div>
            </div>
            <div class="description-section">
                <h4>Tentang Saya</h4>
                <p>{{ $profile->deskripsi }}</p>
                <div class="badge-container">
                    <div class="badge">Web Development</div>
                    <div class="badge">Laravel</div>
                    <div class="badge">UI/UX Design</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>