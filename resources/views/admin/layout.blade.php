<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Admin')</title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin:0; background:#0f172a; color:#e2e8f0; }
        header { background:#1e293b; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; }
        a { color:#93c5fd; text-decoration:none; }
        .container { max-width:1000px; margin: 24px auto; padding: 0 16px;}
        table { width:100%; border-collapse: collapse; background:#111827; }
        th, td { padding:10px 12px; border-bottom:1px solid #334155; }
        .btn { display:inline-block; background:#2563eb; color:white; padding:8px 12px; border-radius:6px; }
        .btn.secondary { background:#334155; }
        .btn.danger { background:#dc2626; }
        input, textarea, select { width:100%; padding:8px; background:#0b1220; color:#e2e8f0; border:1px solid #334155; border-radius:6px;}
        label { display:block; margin:10px 0 6px; color:#a5b4fc; }
        .row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .status { background:#0b1220; padding:10px 12px; border:1px solid #334155; border-radius:6px; margin-bottom:16px;}
    </style>
    @stack('head')
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @endif
</head>
<body>
    <header>
        <div><strong>Admin</strong></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.courses.index') }}" style="margin-left:12px;">Courses</a>
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn secondary" type="submit">Logout</button>
        </form>
    </header>
    <div class="container">
        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
