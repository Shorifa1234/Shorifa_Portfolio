<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0a0a0f; --bg2: #111118; --bg3: #16161f;
            --border: rgba(255,255,255,0.07); --text: #e8e8f0; --muted: #888899;
            --accent: #7c3aed; --accent2: #a855f7; --red: #ef4444; --green: #10b981;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-image: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(124,58,237,0.12) 0%, transparent 70%);
        }

        .login-card {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-logo .icon {
            width: 52px; height: 52px;
            background: rgba(124,58,237,0.15);
            border: 1px solid rgba(124,58,237,0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            font-size: 1.3rem;
            color: var(--accent2);
        }

        .login-logo h1 { font-size: 1.2rem; font-weight: 700; color: white; }
        .login-logo p  { font-size: 0.82rem; color: var(--muted); margin-top: 0.25rem; }

        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.3);
            color: var(--red);
            border-radius: 8px;
            padding: 0.7rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
        }

        .alert-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.3);
            color: var(--green);
            border-radius: 8px;
            padding: 0.7rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
        }

        .form-group { margin-bottom: 1.1rem; }
        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.4rem;
        }

        .input-wrap { position: relative; }
        .input-wrap i {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 0.85rem;
        }

        .form-group input {
            width: 100%;
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            color: var(--text);
            font-family: inherit;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group input:focus { border-color: var(--accent); }

        .field-error { color: var(--red); font-size: 0.78rem; margin-top: 0.3rem; }

        .btn-login {
            width: 100%;
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.85rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s, transform 0.2s;
            margin-top: 0.5rem;
        }
        .btn-login:hover { background: var(--accent2); transform: translateY(-1px); }

        .back-link {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.82rem;
            color: var(--muted);
        }
        .back-link a { color: var(--accent2); text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-logo">
        <div class="icon"><i class="fa-solid fa-lock"></i></div>
        <h1>Admin Panel</h1>
        <p>Sign in to manage your portfolio</p>
    </div>

    @if(session('error'))
    <div class="alert-error"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
    @endif

    @if(session('success'))
    <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-wrap">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="admin@example.com" required autofocus>
            </div>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrap">
                <i class="fa-solid fa-key"></i>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="btn-login">
            <i class="fa-solid fa-right-to-bracket"></i> Sign In
        </button>
    </form>

    <div class="back-link">
        <a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Back to Portfolio</a>
    </div>
</div>

</body>
</html>
