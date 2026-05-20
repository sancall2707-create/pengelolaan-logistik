<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Sistem Logistik PT Bumi Karsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #7f1d1d;
            --primary-light: #c1272d;
            --accent: #f59e0b;
            --accent-dark: #d97706;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #3b0a0a 0%, #7f1d1d 50%, #9b1c1c 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
            position: relative; overflow: hidden;
        }
        body::before {
            content: ''; position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .decor-circle {
            position: absolute; border-radius: 50%;
            background: radial-gradient(circle, rgba(245,158,11,0.1) 0%, transparent 70%);
        }
        .decor-1 { width: 500px; height: 500px; top: -200px; right: -200px; }
        .decor-2 { width: 300px; height: 300px; bottom: -100px; left: -100px; }

        .login-container {
            background: white; border-radius: 24px;
            width: 100%; max-width: 440px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.3);
            overflow: hidden; position: relative; z-index: 1;
        }
        .login-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            padding: 2.5rem 2.5rem 2rem;
            text-align: center; position: relative;
        }
        .login-header::after {
            content: ''; position: absolute; bottom: -1px; left: 0; right: 0;
            height: 20px; background: white; border-radius: 20px 20px 0 0;
        }
        .logo-wrap {
            width: 70px; height: 70px; background: rgba(255,255,255,0.15);
            border-radius: 18px; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem; border: 2px solid rgba(255,255,255,0.25);
        }
        .login-header h1 { color: white; font-size: 1.3rem; font-weight: 800; margin-bottom: 0.3rem; }
        .login-header p { color: rgba(255,255,255,0.7); font-size: 0.85rem; }

        .login-body { padding: 2rem 2.5rem 2.5rem; }
        .login-subtitle { font-size: 0.9rem; color: #64748b; margin-bottom: 1.75rem; text-align: center; }

        .form-group { margin-bottom: 1.1rem; }
        .form-label { display: block; font-size: 0.83rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.9rem; }
        .form-control {
            width: 100%; padding: 0.7rem 0.9rem 0.7rem 2.5rem;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            font-size: 0.9rem; font-family: inherit; color: #1e293b;
            transition: all 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(193,39,45,0.1); }
        .form-control.is-invalid { border-color: #dc2626; }
        .form-control.is-invalid:focus { box-shadow: 0 0 0 3px rgba(220,38,38,0.1); }
        .invalid-feedback { color: #dc2626; font-size: 0.78rem; margin-top: 0.35rem; display: flex; align-items: center; gap: 5px; }
        .toggle-password {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 0.9rem;
            transition: color 0.2s;
        }
        .toggle-password:hover { color: var(--primary); }

        .alert-danger {
            background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c;
            padding: 0.75rem 1rem; border-radius: 10px; margin-bottom: 1.25rem;
            font-size: 0.85rem; display: flex; align-items: center; gap: 8px;
        }

        .btn-login {
            width: 100%; padding: 0.85rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white; border: none; border-radius: 10px;
            font-size: 0.95rem; font-weight: 700; cursor: pointer; font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: all 0.3s; box-shadow: 0 4px 15px rgba(193,39,45,0.3);
            margin-top: 0.5rem;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(193,39,45,0.4); }
        .btn-login:active { transform: translateY(0); }

        .login-footer { text-align: center; margin-top: 1.5rem; }
        .login-footer a { color: var(--primary-light); text-decoration: none; font-size: 0.85rem; font-weight: 600; }
        .login-footer a:hover { text-decoration: underline; }


    </style>
</head>
<body>
<div class="decor-circle decor-1"></div>
<div class="decor-circle decor-2"></div>

<div class="login-container">
    <div class="login-header">
        <div class="logo-wrap">
            <img src="/images/logo-bumi-karya.png" alt="PT Bumi Karsa" style="width:48px; height:48px; object-fit:contain;">
        </div>
        <h1>PT Bumi Karsa</h1>
        <p>Sistem Pengelolaan Logistik Proyek Konstruksi</p>
    </div>

    <div class="login-body">
        <p class="login-subtitle">Masukkan kredensial Anda untuk mengakses sistem</p>

        @if($errors->has('IdPengguna'))
            <div class="alert-danger">
                <i class="fas fa-circle-exclamation"></i>
                {{ $errors->first('IdPengguna') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="IdPengguna">ID Pengguna</label>
                <div class="input-wrap">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="IdPengguna" id="IdPengguna"
                        class="form-control {{ $errors->has('IdPengguna') ? 'is-invalid' : '' }}"
                        value="{{ old('IdPengguna') }}"
                        placeholder="Masukkan ID Pengguna" autocomplete="username" autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="Password">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="Password" id="Password"
                        class="form-control {{ $errors->has('Password') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan Password" autocomplete="current-password">
                    <button type="button" class="toggle-password" onclick="togglePwd()">
                        <i class="fas fa-eye" id="pwdIcon"></i>
                    </button>
                    @if($errors->has('Password'))
                        <div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $errors->first('Password') }}</div>
                    @endif
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Masuk ke Sistem
            </button>
        </form>

        <div class="login-footer">
            <a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>


    </div>
</div>

<script>
function togglePwd() {
    const field = document.getElementById('Password');
    const icon = document.getElementById('pwdIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>
</body>
</html>
