<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; display:flex; align-items:center; justify-content:center; height:100vh; background:#0f172a; color:#e2e8f0; margin:0;}
        .card { width: 360px; background:#111827; padding:24px; border-radius:10px; border:1px solid #334155;}
        label { display:block; margin:10px 0 6px; color:#a5b4fc;}
        input { width:100%; padding:10px; border-radius:6px; border:1px solid #334155; background:#0b1220; color:#e2e8f0;}
        .btn { margin-top:16px; width:100%; padding:10px; border:none; border-radius:6px; background:#2563eb; color:white; font-weight:600;}
        a { color:#93c5fd; text-decoration:none; }
        .errors { color:#fecaca; margin-bottom:8px; }
    </style>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        if (window.localStorage) localStorage.setItem('fx-app','admin');
    </script>
    </head>
<body>
    <div class="card">
        <h2>Admin Login</h2>
        @if ($errors->any())
            <div class="errors">Email ya password theek nahi.</div>
        @endif
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email','admin@example.com') }}" required autofocus>
            <label>Password</label>
            <input type="password" name="password" value="password" required>
            <label style="display:flex;align-items:center;gap:8px;margin-top:12px;">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <button class="btn" type="submit">Login</button>
        </form>
    </div>
</body>
</html>
