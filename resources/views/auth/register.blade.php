<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Melody Inventory</title>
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
            --danger: #ef4444;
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

        /* --- SISI KANAN: FORM REGISTER --- */
        .form-side {
            flex: 1.5; /* Sedikit lebih lebar untuk grid input */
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

        .register-box {
            width: 100%;
            max-width: 650px; /* Ukuran box lebih besar karena grid 2 kolom */
            margin: 0 auto;
        }

        .register-box h2 {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .register-box p {
            color: var(--slate-500);
            font-size: 16px;
            margin-bottom: 35px;
        }

        /* Input Grid */
        .input-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group {
            margin-bottom: 5px;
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

        .input-group input, .input-group textarea {
            width: 100%;
            padding: 16px 20px 16px 52px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            border-radius: 16px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .input-group textarea {
            padding-top: 18px;
            resize: none;
        }

        .input-group input:focus, .input-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.1);
        }

        .input-group input:focus + i, .input-group textarea:focus + i {
            color: var(--primary);
        }

        /* Error Text */
        .error-msg {
            color: var(--danger);
            font-size: 12px;
            font-weight: 600;
            margin-top: 5px;
            display: block;
        }

        .input-error {
            border-color: #fee2e2 !important;
            background-color: #fff1f2 !important;
        }

        .btn-register {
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
            margin-top: 20px;
        }

        .btn-register:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.3);
        }

        .login-prompt {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
            color: var(--slate-500);
            font-weight: 500;
        }

        .login-prompt a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            margin-left: 5px;
        }

        .login-prompt a:hover { text-decoration: underline; }

        .copyright {
            margin-top: 40px;
            font-size: 13px;
            color: #cbd5e1;
            text-align: center;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .visual-side { display: none; }
            .form-side { padding: 40px 24px; }
            .input-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .register-box { max-width: 450px; }
        }
    </style>
</head>
<body>

    <div class="main-container">
        <section class="visual-side">
            <div class="brand-content">
                <i class="fas fa-user-plus"></i>
                <h1>Join the<br>Melody.</h1>
                <p>Buat akun Anda untuk mulai meminjam dan mengelola inventaris alat musik di SMKN 1 Jenangan.</p>
            </div>
            
            <div style="position: absolute; bottom: 40px; left: 40px; opacity: 0.5; font-size: 11px; font-weight: 700; letter-spacing: 3px;">
                START YOUR JOURNEY
            </div>
        </section>

        <section class="form-side">
            <a href="/" class="back-to-home">
                <i class="fas fa-arrow-left"></i> Beranda
            </a>

            <div class="register-box">
                <h2>Daftar Akun.</h2>
                <p>Lengkapi data diri Anda untuk akses ke inventaris.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="input-grid">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required autofocus class="{{ $errors->has('name') ? 'input-error' : '' }}">
                            </div>
                            @if($errors->has('name')) <span class="error-msg">{{ $errors->first('name') }}</span> @endif
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <div class="input-group">
                                <i class="fas fa-at"></i>
                                <input type="text" name="username" value="{{ old('username') }}" placeholder="johndoe88" required class="{{ $errors->has('username') ? 'input-error' : '' }}">
                            </div>
                            @if($errors->has('username')) <span class="error-msg">{{ $errors->first('username') }}</span> @endif
                        </div>

                        <div class="form-group">
                            <label>Alamat Email</label>
                            <div class="input-group">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required class="{{ $errors->has('email') ? 'input-error' : '' }}">
                            </div>
                            @if($errors->has('email')) <span class="error-msg">{{ $errors->first('email') }}</span> @endif
                        </div>

                        <div class="form-group">
                            <label>Nomor WhatsApp</label>
                            <div class="input-group">
                                <i class="fas fa-phone"></i>
                                <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required class="{{ $errors->has('no_hp') ? 'input-error' : '' }}">
                            </div>
                            @if($errors->has('no_hp')) <span class="error-msg">{{ $errors->first('no_hp') }}</span> @endif
                        </div>

                        <div class="form-group full-width">
                            <label>Alamat Lengkap</label>
                            <div class="input-group">
                                <i class="fas fa-map-marker-alt" style="top: 25px;"></i>
                                <textarea name="alamat" rows="2" placeholder="Jl. Raya Jenangan No..." required class="{{ $errors->has('alamat') ? 'input-error' : '' }}">{{ old('alamat') }}</textarea>
                            </div>
                            @if($errors->has('alamat')) <span class="error-msg">{{ $errors->first('alamat') }}</span> @endif
                        </div>

                        <div class="form-group">
                            <label>Kata Sandi</label>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" placeholder="••••••••" required class="{{ $errors->has('password') ? 'input-error' : '' }}">
                            </div>
                            @if($errors->has('password')) <span class="error-msg">{{ $errors->first('password') }}</span> @endif
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Sandi</label>
                            <div class="input-group">
                                <i class="fas fa-check-double"></i>
                                <input type="password" name="password_confirmation" placeholder="••••••••" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-register">
                        Daftar Akun Baru <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="login-prompt">
                    Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </div>

                <div class="copyright">
                    &copy; 2026 Melody Inventory • SMKN 1 Jenangan
                </div>
            </div>
        </section>
    </div>

</body>
</html>