<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','FX Academy')</title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin:0; background: radial-gradient(1000px 600px at 10% 5%, #1a2b6b, #0b1220 60%, #070b16); color:#e5e7eb; min-height:100vh; padding-bottom:70px;}
        .container { max-width:1100px; margin: 0 auto; padding: 20px 16px; }
        .hero { background: linear-gradient(135deg, #1d4ed8, #0ea5e9 50%, #1e293b); padding: 28px; border-radius: 18px; }
        .hero h1 { margin:0 0 6px; font-size:28px;}
        .badge { display:inline-block; background:#0ea5e9; color:#031225; padding:4px 10px; border-radius:999px; font-weight:700; font-size:12px; }
        .card { background:#0b1220; border:1px solid #1e293b; border-radius:14px; padding:16px; }
        .row { display:grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap:16px; }
        a { color:#93c5fd; text-decoration:none; }
        .btn { display:inline-block; padding:10px 14px; background:#2563eb; border-radius:10px; color:white; font-weight:700; }
        .tabs { display:flex; gap:10px; margin: 12px 0; }
        .tab { background:#0b1220; border:1px solid #1e293b; padding:8px 12px; border-radius:10px; }
        .footer-nav { position:fixed; left:0; right:0; bottom:0; background:#0b1220; border-top:1px solid #1e293b; display:flex; justify-content:space-around; padding:10px 0;}
        .footer-nav a { color:#cbd5e1; font-weight:600; }
        .tag { display:inline-block; font-size:12px; color:#cbd5e1; background:#0b1220; border:1px solid #1e293b; padding:4px 8px; border-radius:8px;}
        .pill { display:inline-flex; align-items:center; gap:8px; background:#0b1220; border:1px solid #1e293b; padding:10px 14px; border-radius:14px;}
        .step-card { background:#0b1220; border:1px solid #0b1840; border-radius:16px; padding:16px 18px; }
        .step-title { margin:0; font-size:18px; }
        .muted { color:#a5b4fc; font-size:12px; }
    </style>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @endif
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
    <nav class="footer-nav">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('education.index') }}">Education</a>
        <a href="{{ route('ai.trade') }}">AI Trade</a>
        <a href="{{ route('referral') }}">Referral</a>
        <a href="{{ route('progress') }}">Progress</a>
    </nav>
</body>
</html>
