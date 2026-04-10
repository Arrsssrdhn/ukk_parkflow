<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkFlow - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f8f9fa;
            --card-bg: #ffffff;
            --text: #1a1a2e;
            --subtext: #888;
            --input-bg: #ffffff;
            --input-border: #dee2e6;
            --input-text: #333;
        }
        [data-theme="dark"] {
            --bg: #0f1117;
            --card-bg: #1a1d27;
            --text: #e8eaed;
            --subtext: #aaa;
            --input-bg: #252836;
            --input-border: #3a3d4e;
            --input-text: #e8eaed;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; height: 100vh; display: flex; background: var(--bg); transition: background 0.3s; }

        .left-panel {
            width: 50%;
            background: #3b5bdb;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding: 40px;
        }
        .left-panel .logo-box {
            width: 72px; height: 72px;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px;
            margin-bottom: 24px;
        }
        .left-panel h2 { font-size: 28px; font-weight: 700; margin-bottom: 12px; }
        .left-panel p { font-size: 14px; opacity: 0.85; text-align: center; max-width: 300px; line-height: 1.6; }
        .left-panel .features { display: flex; gap: 24px; margin-top: 32px; font-size: 12px; opacity: 0.8; }

        .right-panel {
            width: 50%;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            transition: background 0.3s;
        }
        .login-box { width: 100%; max-width: 380px; }
        .top-bar { display: flex; justify-content: flex-end; margin-bottom: 32px; }
        .theme-btn {
            background: none; border: 1px solid var(--input-border);
            border-radius: 8px; padding: 6px 12px;
            color: var(--subtext); cursor: pointer; font-size: 14px;
            transition: all 0.2s;
        }
        .theme-btn:hover { border-color: #3b5bdb; color: #3b5bdb; }

        .login-box h4 { font-size: 22px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
        .login-box .subtitle { font-size: 13px; color: var(--subtext); margin-bottom: 28px; }
        .form-label { font-size: 13px; font-weight: 500; color: var(--text); }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--input-border);
            font-size: 13.5px;
            padding: 10px 14px;
            background: var(--input-bg);
            color: var(--input-text);
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #3b5bdb;
            box-shadow: 0 0 0 3px rgba(59,91,219,0.1);
            background: var(--input-bg);
            color: var(--input-text);
        }
        .input-group-text {
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-left: none;
            cursor: pointer;
            color: var(--subtext);
        }
        .input-group .form-control { border-right: none; }
        .btn-main {
            background: #3b5bdb; color: #fff; border: none;
            border-radius: 8px; padding: 11px; font-size: 14px;
            font-weight: 500; width: 100%; cursor: pointer; transition: background 0.15s;
        }
        .btn-main:hover { background: #2f4ac0; }
        .footer-text { text-align: center; font-size: 11px; color: var(--subtext); margin-top: 24px; }
        .switch-link {
            text-align: center; font-size: 13px; color: var(--subtext); margin-top: 16px;
        }
        .switch-link a { color: #3b5bdb; text-decoration: none; font-weight: 500; }
        .switch-link a:hover { text-decoration: underline; }
        .alert { font-size: 13px; padding: 10px 14px; border-radius: 8px; }

        /* Dark mode form fix */
        [data-theme="dark"] .form-control::placeholder { color: #666; }
    </style>
</head>
<body>

<div class="left-panel">
    <div class="logo-box">🚗</div>
    <h2>ParkFlow</h2>
    <p>Sistem manajemen parkir modern yang cerdas, cepat, dan mudah digunakan.</p>
    <div class="features">
        <span>24/7 Monitoring</span>
        <span>Real-time Data</span>
        <span>Smart Reports</span>
    </div>
</div>

<div class="right-panel">
    <div class="login-box">
        <div class="top-bar">
            <button class="theme-btn" onclick="toggleTheme()" id="themeBtn">
                <i class="bi bi-moon"></i>
            </button>
        </div>

        <!-- LOGIN FORM -->
        <div id="formLogin">
            <h4>Selamat Datang</h4>
            <p class="subtitle">Masuk ke dashboard Anda</p>

            @if(session('error'))
                <div class="alert alert-danger mb-3">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="passLogin" class="form-control" placeholder="Masukkan password" required>
                        <span class="input-group-text" onclick="togglePass('passLogin', 'eyeLogin')">
                            <i class="bi bi-eye" id="eyeLogin"></i>
                        </span>
                    </div>
                </div>
                <button type="submit" class="btn-main">Masuk</button>
            </form>

            <div class="switch-link mt-3">
                Belum punya akun? <a href="#" onclick="showRegister()">Daftar sekarang</a>
            </div>
        </div>

        <!-- REGISTER FORM -->
        <div id="formRegister" style="display:none;">
            <h4>Buat Akun Baru</h4>
            <p class="subtitle">Daftar sebagai pengguna ParkFlow</p>

            @if($errors->any())
                <div class="alert alert-danger mb-3">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="/register">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="passReg" class="form-control" placeholder="Minimal 8 karakter" required>
                        <span class="input-group-text" onclick="togglePass('passReg', 'eyeReg')">
                            <i class="bi bi-eye" id="eyeReg"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn-main">Daftar</button>
            </form>

            <div class="switch-link mt-3">
                Sudah punya akun? <a href="#" onclick="showLogin()">Masuk di sini</a>
            </div>
        </div>

        <p class="footer-text">© 2026 ParkFlow. All rights reserved.</p>
    </div>
</div>

<script>
    // Theme toggle
    function toggleTheme() {
        const html = document.documentElement;
        const isDark = html.getAttribute('data-theme') === 'dark';
        html.setAttribute('data-theme', isDark ? 'light' : 'dark');
        document.getElementById('themeBtn').innerHTML = isDark
            ? '<i class="bi bi-moon"></i>'
            : '<i class="bi bi-sun"></i>';
        localStorage.setItem('theme', isDark ? 'light' : 'dark');
    }

    // Load saved theme
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    if (savedTheme === 'dark') {
        document.getElementById('themeBtn').innerHTML = '<i class="bi bi-sun"></i>';
    }

    // Toggle password visibility
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }

    // Switch forms
    function showRegister() {
        document.getElementById('formLogin').style.display = 'none';
        document.getElementById('formRegister').style.display = 'block';
    }
    function showLogin() {
        document.getElementById('formRegister').style.display = 'none';
        document.getElementById('formLogin').style.display = 'block';
    }

    // Auto show register form if there are validation errors from register
    @if($errors->any())
        showRegister();
    @endif
</script>
</body>
</html>
