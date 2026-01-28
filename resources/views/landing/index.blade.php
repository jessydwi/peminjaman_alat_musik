<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Melody Inventory - SMKN 1 Jenangan Ponorogo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4338ca;
            --accent: #f59e0b;
            --dark: #0f172a;
            /* WARNA BARU: Tidak terlalu putih, lebih ke arah abu-abu kebiruan lembut */
            --bg-gradient: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            --card-bg: rgba(255, 255, 255, 0.9);
            --glass: rgba(248, 250, 252, 0.85);
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient); /* Latar belakang sekarang bergradasi */
            color: var(--dark);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Navbar dengan blur lebih kuat */
        header {
            background: var(--glass);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 15px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(100, 116, 139, 0.1);
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        header a.login-btn {
            color: white;
            text-decoration: none;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 10px 28px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        /* Hero Section dengan Sub-Gradient */
        .hero {
            position: relative;
            padding: 200px 6% 140px;
            text-align: center;
            /* Efek Radial untuk memecah warna putih */
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent),
                        radial-gradient(circle at bottom left, rgba(99, 102, 241, 0.05), transparent);
            overflow: hidden;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 64px);
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 24px;
            letter-spacing: -2px;
        }

        .hero h1 span {
            background: linear-gradient(to right, var(--primary), #a855f7);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: clamp(16px, 2vw, 20px);
            color: #475569; /* Warna teks lebih gelap agar kontras */
            max-width: 750px;
            margin: 0 auto 40px;
            line-height: 1.8;
        }

        /* Features Section dengan background sedikit lebih gelap */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 100px 6%;
            background: rgba(226, 232, 240, 0.5); /* Semi-darker background */
            position: relative;
        }

        .card {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
        }

        .card:hover {
            transform: translateY(-15px);
            background: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.15);
            border-color: var(--primary);
        }

        .icon-box {
            width: 65px; height: 65px;
            background: white;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.05);
        }

        /* CTA Section dengan gradasi gelap yang elegan */
        .cta {
            margin: 80px 6%;
            padding: 100px 40px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 48px;
            color: white;
            text-align: center;
            box-shadow: 0 30px 60px -15px rgba(15, 23, 42, 0.3);
        }

        .cta a {
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            color: var(--dark);
            padding: 18px 45px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        footer {
            padding: 60px 6% 30px;
            text-align: center;
            background: transparent;
            color: #64748b;
        }

        /* Tambahan aksen visual agar tidak flat */
        .blob {
            position: absolute;
            width: 500px; height: 500px;
            background: var(--primary);
            filter: blur(120px);
            opacity: 0.05;
            z-index: -1;
            border-radius: 50%;
        }
    </style>
</head>
<body>

<div class="blob" style="top: -100px; right: -100px;"></div>
<div class="blob" style="bottom: 200px; left: -100px;"></div>

<header>
    <div class="logo">
        <i class="fas fa-compact-disc fa-spin" style="animation-duration: 8s;"></i>
        <span>MELODY<span style="color:var(--primary)">INVENTORY</span></span>
    </div>
    <a href="{{ route('login') }}" class="login-btn">Masuk Ke Sistem</a>
</header>

<section class="hero reveal">
    <h1>Kelola Eksplorasi Musik Siswa di <span>SMKN 1 Jenangan</span></h1>
    <p>Platform manajemen inventaris alat musik modern untuk memfasilitasi kreativitas, ketertiban, dan pemeliharaan alat ekstrakurikuler seni musik secara profesional.</p>
    <a href="#fitur" style="text-decoration: none; color: var(--primary); font-weight: 700; background: rgba(99, 102, 241, 0.1); padding: 10px 20px; border-radius: 50px;">
        Pelajari Fitur <i class="fas fa-arrow-down" style="margin-left: 8px;"></i>
    </a>
</section>

<section class="features reveal" id="fitur">
    <div class="card">
        <div class="icon-box"><i class="fas fa-guitar"></i></div>
        <h3>Inventaris Cerdas</h3>
        <p>Katalog lengkap mulai dari Gitar, Drum, hingga Keyboard dengan pelacakan status ketersediaan secara real-time.</p>
    </div>
    <div class="card">
        <div class="icon-box"><i class="fas fa-file-invoice"></i></div>
        <h3>Digital Flow</h3>
        <p>Proses pengajuan pinjam yang paperless. Cukup klik, verifikasi petugas, dan alat siap digunakan untuk latihan.</p>
    </div>
    <div class="card">
        <div class="icon-box"><i class="fas fa-shield-alt"></i></div>
        <h3>Proteksi Aset</h3>
        <p>Monitoring kondisi alat sebelum dan sesudah pinjam untuk memastikan aset sekolah tetap dalam kondisi prima.</p>
    </div>
    <div class="card">
        <div class="icon-box"><i class="fas fa-chart-pie"></i></div>
        <h3>Analistik Ekstra</h3>
        <p>Laporan otomatis mengenai frekuensi penggunaan alat untuk bahan evaluasi pengembangan bakat siswa.</p>
    </div>
</section>

<section class="cta reveal">
    <div class="cta-content">
        <h2>Siap Berharmonisasi?</h2>
        <p style="color: #cbd5e1; margin-bottom: 40px;">Mulai kelola bakat musik siswa dengan sistem yang lebih terorganisir.</p>
        <a href="{{ route('login') }}">Buka Dashboard <i class="fas fa-chevron-right" style="font-size: 14px; margin-left: 8px;"></i></a>
    </div>
</section>

<footer>
    <p>&copy; 2026 UKK RPL - SMKN 1 Jenangan Ponorogo. <br>Sistem Manajemen Inventori Seni Musik.</p>
</footer>

<script>
    window.addEventListener('scroll', reveal);
    function reveal() {
        var reveals = document.querySelectorAll('.reveal');
        for (var i = 0; i < reveals.length; i++) {
            var windowHeight = window.innerHeight;
            var revealTop = reveals[i].getBoundingClientRect().top;
            var revealPoint = 100;
            if (revealTop < windowHeight - revealPoint) {
                reveals[i].classList.add('active');
            }
        }
    }
    reveal();
</script>

</body>
</html>