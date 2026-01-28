<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'PetCare - Sistem Penitipan Hewan Terpercaya')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PetCare menyediakan layanan penitipan hewan peliharaan yang aman, nyaman, dan terpercaya. Rawat hewan kesayangan Anda dengan tenaga profesional.">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS untuk tampilan yang lebih menarik -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
        }
        .hero {
            background: linear-gradient(to right, rgba(0, 123, 255, 0.8), rgba(40, 167, 69, 0.8)), url('https://via.placeholder.com/1920x600?text=Hewan+Peliharaan') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        .btn-custom {
            background-color: #28a745;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
        }
        .btn-custom:hover {
            background-color: #218838;
        }
        .section {
            padding: 60px 0;
        }
        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        footer {
            background-color: #343a40;
            color: white;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="/">PetCare</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="#keunggulan">Keunggulan</a></li>
                <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- CONTENT -->
@yield('content')
<div class="content">
    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <h1>Selamat Datang di PetCare</h1>
            <p>Sistem penitipan hewan peliharaan terpercaya untuk anjing, kucing, dan hewan kesayangan Anda. Kami memberikan perawatan terbaik dengan tenaga profesional.</p>
            <a href="/login" class="btn btn-custom">Pesan Penitipan Sekarang</a>
        </div>
    </section>

    <!-- LAYANAN SECTION -->
    <section id="layanan" class="section bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Layanan Kami</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <img src="https://via.placeholder.com/300x200?text=Penitipan+Hewan" class="card-img-top" alt="Penitipan Hewan">
                        <div class="card-body">
                            <h5 class="card-title">Penitipan Hewan</h5>
                            <p class="card-text">Rawat hewan peliharaan Anda dengan aman selama Anda pergi. Kami menyediakan tempat yang nyaman dan terawat.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <img src="https://via.placeholder.com/300x200?text=Grooming" class="card-img-top" alt="Grooming">
                        <div class="card-body">
                            <h5 class="card-title">Grooming</h5>
                            <p class="card-text">Layanan grooming profesional untuk menjaga kebersihan dan kesehatan bulu hewan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <img src="https://via.placeholder.com/300x200?text=Kesehatan" class="card-img-top" alt="Kesehatan">
                        <div class="card-body">
                            <h5 class="card-title">Konsultasi Kesehatan</h5>
                            <p class="card-text">Konsultasi dengan dokter hewan untuk memastikan kesehatan hewan peliharaan Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KEUNGGULAN SECTION -->
    <section id="keunggulan" class="section">
        <div class="container">
            <h2 class="text-center mb-5">Mengapa Memilih PetCare?</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h4>✅ Tenaga Profesional</h4>
                    <p>Tim kami terdiri dari ahli hewan yang berpengalaman dan penuh kasih sayang.</p>
                </div>
                <div class="col-md-6 mb-4">
                    <h4>✅ Fasilitas Modern</h4>
                    <p>Kami memiliki fasilitas penitipan yang modern, bersih, dan aman untuk hewan Anda.</p>
                </div>
                <div class="col-md-6 mb-4">
                    <h4>✅ Harga Terjangkau</h4>
                    <p>Layanan berkualitas dengan harga yang kompetitif dan transparan.</p>
                </div>
                <div class="col-md-6 mb-4">
                    <h4>✅ 24/7 Monitoring</h4>
                    <p>Pantau kondisi hewan Anda kapan saja melalui aplikasi kami.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIAL SECTION (Opsional, untuk menambah daya tarik) -->
    <section class="section bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Apa Kata Pelanggan Kami?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">"PetCare sangat membantu saat saya traveling. Anjing saya terawat dengan baik!"</p>
                            <footer class="blockquote-footer">Ani, Jakarta</footer>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">"Layanan grooming-nya bagus, kucing saya jadi lebih cantik."</p>
                            <footer class="blockquote-footer">Budi, Bandung</footer>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">"Tim profesional dan fasilitasnya top. Recommended!"</p>
                            <footer class="blockquote-footer">Cici, Surabaya</footer>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <div class="container">
        <p>&copy; {{ date('Y') }} PetCare | Sistem Penitipan Hewan Terpercaya. Semua hak dilindungi.</p>
        <p>Hubungi kami: info@petcare.com | +62 123 456 789</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>