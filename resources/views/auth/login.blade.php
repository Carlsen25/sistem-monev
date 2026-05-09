<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiMoEv</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: system-ui, sans-serif;
            background: #0d1117;
            color: #e6edf3;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 16px;
            padding: 40px;
            width: 400px;
        }
        .login-card h1 {
            font-size: 28px;
            margin-bottom: 4px;
        }
        .login-card h1 span { color: #2f81f7; }
        .login-card p {
            color: #8b949e;
            margin-bottom: 32px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-size: 12px;
            color: #8b949e;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            background: #0d1117;
            border: 1px solid #30363d;
            border-radius: 8px;
            color: white;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            background: #2f81f7;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .error {
            color: #f85149;
            font-size: 12px;
            margin-top: 8px;
        }
        .demo-hint {
            margin-top: 24px;
            padding: 16px;
            background: #0d1117;
            border-radius: 8px;
            font-size: 12px;
        }
        .demo-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
        }
        .demo-badge {
            background: rgba(47,129,247,0.12);
            color: #2f81f7;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Si<span>MoEv</span></h1>
        <p>Sistem Monitoring & Evaluasi Kegiatan</p>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            @error('username')
                <div class="error">{{ $message }}</div>
            @enderror
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <div class="demo-hint">
            <strong>Demo Akun:</strong><br>
            <div class="demo-row"><span>Admin</span> <span><span class="demo-badge">admin</span> / <span class="demo-badge">admin123</span></span></div>
            <div class="demo-row"><span>Panitia</span> <span><span class="demo-badge">panitia</span> / <span class="demo-badge">panitia123</span></span></div>
            <div class="demo-row"><span>Pimpinan</span> <span><span class="demo-badge">pimpinan</span> / <span class="demo-badge">pimpinan123</span></span></div>
        </div>
    </div>
</body>
</html>