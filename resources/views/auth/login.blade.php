<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Modern - Melody Inventory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4338ca;
            --dark: #0f172a;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --bg-soft: #f8fafc;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-soft);
            overflow-x: hidden;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        /* --- SISI KIRI: VISUAL BRAND --- */
        .visual-side {
            flex: 1.2;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .visual-side::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px; left: -100px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .brand-content i {
            font-size: 80px;
            margin-bottom: 30px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));
        }

        .brand-content h1 {
            font-size: 48px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -1.5px;
            line-height: 1.1;
        }

        .brand-content p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 420px;
            margin: 25px auto 0;
            line-height: 1.6;
        }

        /* --- SISI KANAN: FORM LOGIN --- */
        .form-side {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 80px;
            position: relative;
        }

        .back-to-home {
            position: absolute;
            top: 40px;
            right: 40px;
            text-decoration: none;
            color: var(--slate-500);
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-to-home:hover { color: var(--primary); transform: translateX(-5px); }

        .login-box {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
        }

        .login-box h2 {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .login-box p {
            color: var(--slate-500);
            font-size: 16px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--slate-400);
            font-size: 18px;
            transition: 0.3s;
        }

        .input-group input {
            width: 100%;
            padding: 16px 20px 16px 52px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            border-radius: 16px;
            font-size: 16px;
            font-family: inherit;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.1);
        }

        .input-group input:focus + i {
            color: var(--primary);
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--slate-500);
            cursor: pointer;
        }

        .forgot-pass {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
        }

        .btn-login {
            width: 100%;
            padding: 18px;
            background: var(--dark);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.3);
        }

        /* --- BAGIAN REGISTER LINK --- */
        .register-prompt {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
            color: var(--slate-500);
            font-weight: 500;
        }

        .register-prompt a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            margin-left: 5px;
        }

        .register-prompt a:hover {
            text-decoration: underline;
        }

        .copyright {
            margin-top: 50px;
            font-size: 13px;
            color: #cbd5e1;
            text-align: center;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .visual-side { display: none; }
            .form-side { padding: 40px 20px; }
            .login-box { max-width: 400px; }
        }
    </style>
</head>
<body>

    <div class="main-container">
        <section class="visual-side">
            <div class="brand-content">
                <i class="fas fa-compact-disc fa-spin" style="animation-duration: 10s;"></i>
                <h1>Melody<br>Inventory.</h1>
                <p>Manajemen alat musik profesional untuk masa depan kreativitas siswa SMKN 1 Jenangan.</p>
            </div>
            
            <div style="position: absolute; bottom: 40px; left: 40px; opacity: 0.5; font-size: 11px; font-weight: 700; letter-spacing: 3px;">
                EXCELLENCE IN ART
            </div>
        </section>

        <section class="form-side">
            <a href="/" class="back-to-home">
                <i class="fas fa-arrow-left"></i> Beranda
            </a>

            <div class="login-box">
                <h2>Selamat Datang.</h2>
                <p>Silakan masuk untuk mengelola instrumen musik Anda.</p>

                @if ($errors->any())
                    <div style="background: #fff1f2; color: #e11d48; padding: 16px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; border: 1px solid #ffe4e6; font-weight: 600;">
                        <i class="fas fa-exclamation-circle me-2"></i> Email atau kata sandi salah.
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label>Alamat Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="••••••••••••" required>
                        </div>
                    </div>

                    <div class="form-footer">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" style="accent-color: var(--primary); width: 17px; height: 17px;"> 
                            Ingat saya
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-pass">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-login">
                        Masuk Sekarang <i class="fas fa-chevron-right"></i>
                    </button>
                </form>

                {{-- Link ke Halaman Register --}}
                <div class="register-prompt">
                    Belum memiliki akun? <a href="{{ route('register') }}">Buat akun baru</a>
                </div>

                <div class="copyright">
                    &copy; 2026 Melody Inventory • SMKN 1 Jenangan
                </div>
            </div>
        </section>
    </div>

</body>
</html>