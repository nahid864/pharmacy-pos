<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PharmaCare POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #1B2A4A 0%, #0f1e36 50%, #1a3a2a 100%);
        }
        /* Left panel */
        .login-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 40px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231F8A70' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .left-content { position: relative; z-index: 1; text-align: center; max-width: 380px; }
        .brand-icon {
            width: 72px; height: 72px;
            background: #1F8A70;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 36px; font-weight: 900; color: #fff;
            margin: 0 auto 20px;
            box-shadow: 0 12px 32px rgba(31,138,112,.4);
        }
        .brand-name { font-size: 30px; font-weight: 800; line-height: 1.1; }
        .brand-name span { display: block; font-size: 13px; font-weight: 400; color: rgba(255,255,255,.55); letter-spacing: 2px; margin-top: 4px; }
        .left-tagline { margin-top: 28px; font-size: 14px; color: rgba(255,255,255,.65); line-height: 1.8; }
        .left-features { margin-top: 32px; text-align: left; }
        .left-feature { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; font-size: 13px; color: rgba(255,255,255,.8); }
        .left-feature i { color: #7CC242; font-size: 15px; width: 18px; }

        /* Right panel */
        .login-right {
            width: 480px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
        }
        .login-box { width: 100%; }
        .login-box h2 { font-size: 26px; font-weight: 800; color: #1B2A4A; margin-bottom: 6px; }
        .login-box .subtitle { font-size: 13px; color: #6c757d; margin-bottom: 32px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 7px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; }
        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #111;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .input-wrap input:focus { border-color: #1F8A70; box-shadow: 0 0 0 3px rgba(31,138,112,.12); }
        .input-wrap input.is-invalid { border-color: #ef4444; }

        .error-msg { font-size: 12px; color: #ef4444; margin-top: 5px; }
        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca;
            color: #dc2626; border-radius: 8px;
            padding: 12px 16px; font-size: 13px; margin-bottom: 20px;
        }
        .alert-success {
            background: #f0fdf4; border: 1px solid #bbf7d0;
            color: #15803d; border-radius: 8px;
            padding: 12px 16px; font-size: 13px; margin-bottom: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #1F8A70;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .1s;
            margin-top: 6px;
        }
        .btn-submit:hover { background: #1B2A4A; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        .back-link { display: block; text-align: center; margin-top: 20px; font-size: 13px; color: #6c757d; }
        .back-link a { color: #1F8A70; font-weight: 600; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .login-left { display: none; }
            .login-right { width: 100%; padding: 40px 24px; }
        }
    </style>
</head>
<body>

<!-- Left branding panel -->
<div class="login-left">
    <div class="left-content">
        <div class="brand-icon">V</div>
        <div class="brand-name">
            PharmaCare POS
            <span>PHARMACY MANAGEMENT</span>
        </div>
        <p class="left-tagline">
            A complete POS &amp; management system built for modern pharmacies.
        </p>
        <div class="left-features">
            <div class="left-feature"><i class="fas fa-cash-register"></i> Fast POS checkout &amp; invoicing</div>
            <div class="left-feature"><i class="fas fa-boxes"></i> Real-time inventory &amp; expiry tracking</div>
            <div class="left-feature"><i class="fas fa-users"></i> Customer &amp; due management</div>
            <div class="left-feature"><i class="fas fa-chart-bar"></i> Accounts &amp; financial reports</div>
            <div class="left-feature"><i class="fas fa-shield-alt"></i> Role-based access control</div>
        </div>
    </div>
</div>

<!-- Right login panel -->
<div class="login-right">
    <div class="login-box">
        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to access the PharmaCare admin panel</p>

        @if(session('success'))
            <div class="alert-success"><i class="fas fa-check-circle" style="margin-right:6px;"></i>{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error"><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@pharmacare.com"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        autocomplete="email"
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        autocomplete="current-password"
                    >
                </div>
                @error('password')
                    <div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-sign-in-alt" style="margin-right:8px;"></i> Sign In
            </button>
        </form>

        <a href="{{ route('landing') }}" class="back-link">
            <i class="fas fa-arrow-left" style="margin-right:4px;"></i> Back to Home
        </a>
    </div>
</div>

</body>
</html>
